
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
    """Return current timestamp."""
    return datetime.now().strftime("%Y-%m-%d %H:%M:%S")


class SyncDataDesaCommand:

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

        result = pom_get_data(token, "masterdata_kelurahan")

        if not result or "data" not in result:
            print(colored("Data tidak ditemukan / error API", "red"))
            return

        data = result["data"]

        if not data:
            print(colored("Tidak ada data desa untuk disinkronisasi.", "yellow"))
            return

        total_insert = 0
        total_update_satudata = 0
        total_update_desa = 0

        try:

            for item in data:

                id_satudata = item["id"]
                id_desa = item["kode_kelurahan"]
                id_kecamatan = item["kode_kecamatan"]
                nama = item["nama_kelurahan"]
                tgl = fix_datetime(item.get("tanggal_pembaharuan"))

                # ==================================================
                # TAHAP 1: CEK BERDASARKAN id_satudata
                # ==================================================

                self.cursor.execute(
                    """
                    SELECT id_desa
                    FROM tb_desa
                    WHERE id_satudata = %s
                    """,
                    (id_satudata,)
                )

                exists = self.cursor.fetchone()

                if exists:

                    # UPDATE berdasarkan id_satudata
                    sql = """
                        UPDATE tb_desa SET
                            id_desa = %s,
                            id_kecamatan = %s,
                            nama_desa = %s,
                            tanggal_pembaharuan = %s,
                            updated_at = %s
                        WHERE id_satudata = %s
                    """

                    params = (
                        id_desa,
                        id_kecamatan,
                        nama,
                        tgl,
                        now(),
                        id_satudata
                    )

                    self.cursor.execute(sql, params)
                    total_update_satudata += 1

                else:

                    # ==================================================
                    # TAHAP 2: CEK BERDASARKAN id_desa
                    # ==================================================

                    self.cursor.execute(
                        """
                        SELECT id_desa
                        FROM tb_desa
                        WHERE id_desa = %s
                        """,
                        (id_desa,)
                    )

                    exists = self.cursor.fetchone()

                    if exists:

                        # UPDATE berdasarkan id_desa
                        # Sekaligus memperbarui id_satudata
                        sql = """
                            UPDATE tb_desa SET
                                id_satudata = %s,
                                id_kecamatan = %s,
                                nama_desa = %s,
                                tanggal_pembaharuan = %s,
                                updated_at = %s
                            WHERE id_desa = %s
                        """

                        params = (
                            id_satudata,
                            id_kecamatan,
                            nama,
                            tgl,
                            now(),
                            id_desa
                        )

                        self.cursor.execute(sql, params)
                        total_update_desa += 1

                    else:

                        # ==================================================
                        # TAHAP 3: INSERT DATA BARU
                        # ==================================================

                        sql = """
                            INSERT INTO tb_desa (
                                id_desa,
                                id_satudata,
                                id_kecamatan,
                                nama_desa,
                                tanggal_pembaharuan,
                                updated_at
                            ) VALUES (%s, %s, %s, %s, %s, %s)
                        """

                        params = (
                            id_desa,
                            id_satudata,
                            id_kecamatan,
                            nama,
                            tgl,
                            now()
                        )

                        self.cursor.execute(sql, params)
                        total_insert += 1

            # Commit seluruh transaksi
            self.db.commit()

            print(colored("\n====================================", "green"))
            print(colored("SINKRONISASI DESA BERHASIL", "green"))
            print(colored("====================================", "green"))

            print(colored(f"Total data API              : {len(data)}", "cyan"))
            print(colored(f"Update berdasarkan satudata : {total_update_satudata}", "yellow"))
            print(colored(f"Update berdasarkan id_desa  : {total_update_desa}", "yellow"))
            print(colored(f"Total INSERT                : {total_insert}", "green"))

            print(colored("====================================", "green"))

        except Exception as e:

            self.db.rollback()

            print(colored(
                f"\nGagal sinkronisasi desa: {e}",
                "red"
            ))

            raise

    def run(self):

        print(colored("Worker progress Desa...", "green"))
        print(colored("Progress task desa...", "yellow"))

        try:
            self.sync_data()

            print(colored("Completed", "green"))

        finally:
            self.cursor.close()
            self.db.close()


if __name__ == "__main__":
    SyncDataDesaCommand().run()
