
from typing import Optional
from datetime import datetime
from time import time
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

        start_time = time()

        print(colored("\nMengambil token BPOM...", "cyan"), flush=True)

        token = self.get_token()

        if not token:
            print(colored("Gagal mendapatkan token!", "red"), flush=True)
            return

        print(colored("Token berhasil didapatkan.", "green"), flush=True)

        print(colored("\nMengambil data master kelurahan dari API...", "cyan"), flush=True)

        result = pom_get_data(token, "masterdata_kelurahan")

        if not result or "data" not in result:
            print(colored("Data tidak ditemukan / error API", "red"), flush=True)
            return

        data = result["data"]

        if not data:
            print(colored("Tidak ada data desa untuk disinkronisasi.", "yellow"), flush=True)
            return

        total_data = len(data)

        total_insert = 0
        total_update_satudata = 0
        total_update_desa = 0

        print(colored(f"\nTotal data diterima: {total_data}", "cyan"), flush=True)
        print(colored("Memulai proses sinkronisasi...\n", "green"), flush=True)

        try:

            for index, item in enumerate(data, start=1):

                id_satudata = item["id"]
                id_desa = item["kode_kelurahan"]
                id_kecamatan = item["kode_kecamatan"]
                nama = item["nama_kelurahan"]
                tgl = fix_datetime(item.get("tanggal_pembaharuan"))

                progress = (index / total_data) * 100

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

                    status = colored("[UPDATE SATUDATA]", "yellow")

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

                        status = colored("[UPDATE ID DESA]", "cyan")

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

                        status = colored("[INSERT]", "green")

                # ==================================================
                # TAMPILKAN PROGRESS
                # ==================================================

                print(
                    f"[{index}/{total_data}] "
                    f"{progress:.2f}% | "
                    f"{status} | "
                    f"ID: {id_desa} | "
                    f"{nama}",
                    flush=True
                )

            # Commit seluruh transaksi
            self.db.commit()

            elapsed_time = time() - start_time

            print(colored("\n========================================", "green"))
            print(colored("SINKRONISASI DESA BERHASIL", "green"))
            print(colored("========================================", "green"))

            print(colored(f"Total data API              : {total_data}", "cyan"))
            print(colored(f"Update berdasarkan satudata : {total_update_satudata}", "yellow"))
            print(colored(f"Update berdasarkan id_desa  : {total_update_desa}", "cyan"))
            print(colored(f"Total INSERT                : {total_insert}", "green"))

            print(colored("----------------------------------------", "green"))
            print(colored(f"Total proses                : {total_insert + total_update_satudata + total_update_desa}", "cyan"))
            print(colored(f"Waktu proses                : {elapsed_time:.2f} detik", "cyan"))
            print(colored("========================================", "green"))

        except Exception as e:

            self.db.rollback()

            print(colored(
                f"\nGagal sinkronisasi desa: {e}",
                "red"
            ), flush=True)

            raise

    def run(self):

        print(colored("========================================", "green"))
        print(colored("WORKER SYNC DATA DESA", "green"))
        print(colored("========================================", "green"))

        try:
            self.sync_data()

            print(colored("\nCompleted", "green"), flush=True)

        finally:
            self.cursor.close()
            self.db.close()


if __name__ == "__main__":
    SyncDataDesaCommand().run()
