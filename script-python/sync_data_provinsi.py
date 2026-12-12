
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


class SyncDataProvinsiCommand:

    def __init__(self):
        self.db = db.connect()
        self.cursor = self.db.cursor()

    def get_token(self) -> Optional[str]:
        result_token = pom_login()

        if not result_token:
            return None

        return result_token.get("data", {}).get("access_token")

    def sync_data(self) -> None:

        token = self.get_token()

        if not token:
            print(colored("Gagal mendapatkan token!", "red"))
            return

        result = pom_get_data(token, "masterdata_provinsi")

        if not result or "data" not in result:
            print(colored("Data tidak ditemukan / error API", "red"))
            return

        data = result["data"]

        if not data:
            print(colored("Tidak ada data provinsi untuk disinkronisasi.", "yellow"))
            return

        total_insert = 0
        total_update_satudata = 0
        total_update_prov = 0

        try:

            for item in data:

                id_satudata = item["id"]
                id_prov = item["kode_provinsi"]
                nama_prov = item["nama_provinsi"]
                tanggal_update = fix_datetime(
                    item.get("tanggal_pembaharuan")
                )

                # ==================================================
                # TAHAP 1: CEK BERDASARKAN id_satudata
                # ==================================================

                self.cursor.execute(
                    """
                    SELECT id_prov
                    FROM tb_provinsi
                    WHERE id_satudata = %s
                    """,
                    (id_satudata,)
                )

                exists = self.cursor.fetchone()

                if exists:

                    # UPDATE berdasarkan id_satudata
                    sql = """
                        UPDATE tb_provinsi SET
                            id_prov = %s,
                            nama_prov = %s,
                            tanggal_pembaharuan = %s,
                            updated_at = %s
                        WHERE id_satudata = %s
                    """

                    params = (
                        id_prov,
                        nama_prov,
                        tanggal_update,
                        now(),
                        id_satudata
                    )

                    self.cursor.execute(sql, params)
                    total_update_satudata += 1

                else:

                    # ==================================================
                    # TAHAP 2: CEK BERDASARKAN id_prov
                    # ==================================================

                    self.cursor.execute(
                        """
                        SELECT id_prov
                        FROM tb_provinsi
                        WHERE id_prov = %s
                        """,
                        (id_prov,)
                    )

                    exists = self.cursor.fetchone()

                    if exists:

                        # UPDATE berdasarkan id_prov
                        # Sekaligus memperbarui id_satudata
                        sql = """
                            UPDATE tb_provinsi SET
                                id_satudata = %s,
                                nama_prov = %s,
                                tanggal_pembaharuan = %s,
                                updated_at = %s
                            WHERE id_prov = %s
                        """

                        params = (
                            id_satudata,
                            nama_prov,
                            tanggal_update,
                            now(),
                            id_prov
                        )

                        self.cursor.execute(sql, params)
                        total_update_prov += 1

                    else:

                        # ==================================================
                        # TAHAP 3: INSERT DATA BARU
                        # ==================================================

                        sql = """
                            INSERT INTO tb_provinsi (
                                id_prov,
                                id_satudata,
                                nama_prov,
                                tanggal_pembaharuan,
                                created_at
                            ) VALUES (%s, %s, %s, %s, %s)
                        """

                        params = (
                            id_prov,
                            id_satudata,
                            nama_prov,
                            tanggal_update,
                            now()
                        )

                        self.cursor.execute(sql, params)
                        total_insert += 1

            # Commit seluruh transaksi
            self.db.commit()

            print(colored("\n====================================", "green"))
            print(colored("SINKRONISASI PROVINSI BERHASIL", "green"))
            print(colored("====================================", "green"))

            print(colored(f"Total data API              : {len(data)}", "cyan"))
            print(colored(f"Update berdasarkan satudata : {total_update_satudata}", "yellow"))
            print(colored(f"Update berdasarkan id_prov  : {total_update_prov}", "yellow"))
            print(colored(f"Total INSERT                : {total_insert}", "green"))

            print(colored("====================================", "green"))

        except Exception as e:

            self.db.rollback()

            print(colored(
                f"\nGagal sinkronisasi provinsi: {e}",
                "red"
            ))

            raise

    def run(self):

        print(colored("Worker progress...", "green"))
        print(colored("Progress task provinsi...", "yellow"))

        try:
            self.sync_data()

            print(colored("Completed", "green"))

        finally:
            self.cursor.close()
            self.db.close()


if __name__ == "__main__":
    SyncDataProvinsiCommand().run()
