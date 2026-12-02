import time
from typing import Optional
from datetime import datetime
from termcolor import colored
from helper_bpom import pom_login, pom_get_data
from mysql import Mysql as db


def fix_datetime(value: Optional[str]) -> Optional[str]:
    """Convert ISO8601 datetime to MySQL DATETIME"""
    if not value:
        return None
    try:
        dt = datetime.fromisoformat(value.replace("Z", "+00:00"))
        return dt.strftime("%Y-%m-%d %H:%M:%S")
    except Exception:
        return None


def now() -> str:
    """Return current_timestamp"""
    return datetime.now().strftime("%Y-%m-%d %H:%M:%S")


class SyncDataProvinsiCommand:

    def __init__(self):
        self.db = db.connect()
        self.cursor = self.db.cursor()

    def get_token(self) -> Optional[str]:
        result_token = pom_login()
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

        for item in result["data"]:

            id_satudata = item["id"]
            id_prov = item["kode_provinsi"]  # now used as PK
            nama_prov = item["nama_provinsi"]

            self.cursor.execute(
                "SELECT id_prov FROM tb_provinsi WHERE id_satudata=%s", (id_satudata,)
            )
            exists = self.cursor.fetchone()

            
            tanggal_update = fix_datetime(item["tanggal_pembaharuan"])

            if exists:
                sql = """
                    UPDATE tb_provinsi SET
                        id_prov=%s,
                        nama_prov=%s,
                        tanggal_pembaharuan=%s,
                        updated_at=%s
                    WHERE id_satudata=%s
                """

                params = (
                    id_prov,
                    nama_prov,
                    tanggal_update,
                    now(),
                    id_satudata  # WHERE id_prov
                )

                self.cursor.execute(sql, params)

            else:
                sql = """
                    INSERT INTO tb_provinsi (
                        id_prov, id_satudata, nama_prov, tanggal_pembaharuan, created_at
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

            self.db.commit()

    def run(self):
        print(colored("Worker progress...", "green"))

        while True:
            print(colored("progress task provinsi...", "yellow"))
            self.sync_data()
            print(colored("Completed", "yellow"))
            time.sleep(5)


if __name__ == "__main__":
    SyncDataProvinsiCommand().run()
