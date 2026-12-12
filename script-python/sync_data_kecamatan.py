
from typing import Optional
from datetime import datetime
from termcolor import colored

from helper_bpom import pom_login, pom_get_data
from mysql import Mysql as db


def fix_datetime(value: Optional[str]) -> Optional[str]:
    """Convert ISO8601 datetime to MySQL DATETIME."""
    if not value:
        return None

    try:
        dt = datetime.fromisoformat(value.replace("Z", "+00:00"))
        return dt.strftime("%Y-%m-%d %H:%M:%S")
    except (ValueError, TypeError):
        return None


def now() -> str:
    return datetime.now().strftime("%Y-%m-%d %H:%M:%S")


class SyncDataKecamatanCommand:

    def __init__(self):
        self.db = db.connect()
        self.cursor = self.db.cursor()

    def get_token(self) -> Optional[str]:
        result = pom_login()

        if not result:
            return None

        return result.get("data", {}).get("access_token")

    def sync_data(self) -> None:

        token = self.get_token()

        if not token:
            print(colored("Gagal mendapatkan token!", "red"))
            return

        result = pom_get_data(token, "masterdata_kecamatan")

        if not result or "data" not in result:
            print(colored("Data tidak ditemukan / error API", "red"))
            return

        data = result["data"]

        if not data:
            print(colored("Tidak ada data kecamatan untuk disinkronisasi.", "yellow"))
            return

        total_insert = 0
        total_update_satudata = 0
        total_update_kecamatan = 0

        try:

            for item in data:

                id_satudata = item["id"]
                id_kecamatan = item["kode_kecamatan"]
                id_kota = item["kode_kabkota"]
                nama = item["nama_kecamatan"]
                tgl = fix_datetime(item.get("tanggal_pembaharuan"))

                # ==================================================
                # TAHAP 1: CEK BERDASARKAN id_satudata
                # ==================================================

                self.cursor.execute(
                    """
                    SELECT id_kecamatan
                    FROM tb_kecamatan
                    WHERE id_satudata = %s
                    """,
                    (id_satudata,)
                )

                exists = self.cursor.fetchone()

                if exists:

                    # UPDATE berdasarkan id_satudata
                    sql = """
                        UPDATE tb_kecamatan SET
                            id_kecamatan = %s,
                            id_kota = %s,
                            id_kota_old = %s,
                            nama_kecamatan = %s,
                            tanggal_pembaharuan = %s,
                            updated_at = %s
                        WHERE id_satudata = %s
                    """

                    params = (
                        id_kecamatan,
                        id_kota,
                        id_kota,
                        nama,
                        tgl,
                        now(),
                        id_satudata
                    )

                    self.cursor.execute(sql, params)
                    total_update_satudata += 1

                else:

                    # ==================================================
                    # TAHAP 2: CEK BERDASARKAN id_kecamatan
                    # ==================================================

                    self.cursor.execute(
                        """
                        SELECT id_kecamatan
                        FROM tb_kecamatan
                        WHERE id_kecamatan = %s
                        """,
                        (id_kecamatan,)
                    )

                    exists = self.cursor.fetchone()

                    if exists:

                        # UPDATE berdasarkan id_kecamatan
                        # Memperbarui id_satudata dan data lainnya
                        sql = """
                            UPDATE tb_kecamatan SET
                                id_satudata = %s,
                                id_kota = %s,
                                id_kota_old = %s,
                                nama_kecamatan = %s,
                                tanggal_pembaharuan = %s,
                                updated_at = %s
                            WHERE id_kecamatan = %s
                        """

                        params = (
                            id_satudata,
                            id_kota,
                            id_kota,
                            nama,
                            tgl,
                            now(),
                            id_kecamatan
                        )

                        self.cursor.execute(sql, params)
                        total_update_kecamatan += 1

                    else:

                        # ==================================================
                        # TAHAP 3: INSERT DATA BARU
                        # ==================================================

                        sql = """
                            INSERT INTO tb_kecamatan (
                                id_kecamatan,
                                id_satudata,
                                id_kota,
                                id_kota_old,
                                nama_kecamatan,
                                tanggal_pembaharuan,
                                updated_at
                            ) VALUES (%s, %s, %s, %s, %s, %s, %s)
                        """

                        params = (
                            id_kecamatan,
                            id_satudata,
                            id_kota,
                            id_kota,
                            nama,
                            tgl,
                            now()
                        )

                        self.cursor.execute(sql, params)
                        total_insert += 1

            # Commit seluruh transaksi
            self.db.commit()

            print(colored("\n====================================", "green"))
            print(colored("SINKRONISASI KECAMATAN BERHASIL", "green"))
            print(colored("====================================", "green"))

            print(colored(f"Total data API              : {len(data)}", "cyan"))
            print(colored(f"Update berdasarkan satudata : {total_update_satudata}", "yellow"))
            print(colored(f"Update berdasarkan kecamatan: {total_update_kecamatan}", "yellow"))
            print(colored(f"Total INSERT                : {total_insert}", "green"))

            print(colored("====================================", "green"))

        except Exception as e:

            self.db.rollback()

            print(colored(
                f"\nGagal sinkronisasi kecamatan: {e}",
                "red"
            ))

            raise

    def run(self):

        print(colored("Worker progress Kecamatan...", "green"))
        print(colored("Progress task kecamatan...", "yellow"))

        try:
            self.sync_data()

            print(colored("Completed", "green"))

        finally:
            self.cursor.close()
            self.db.close()


if __name__ == "__main__":
    SyncDataKecamatanCommand().run()
