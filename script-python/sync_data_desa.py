import time
from typing import Optional
from datetime import datetime
from termcolor import colored
from helper_bpom import pom_login, pom_get_data
from mysql import Mysql as db


def fix_datetime(value: Optional[str]) -> Optional[str]:
    """Convert ISO 8601 datetime (e.g. 2025-03-06T14:22:57.000Z) to MySQL DATETIME"""
    if not value:
        return None
    try:
        dt = datetime.fromisoformat(value.replace("Z", "+00:00"))
        return dt.strftime("%Y-%m-%d %H:%M:%S")
    except Exception:
        return None


def now() -> str:
    """Return current timestamp"""
    return datetime.now().strftime("%Y-%m-%d %H:%M:%S")


class SyncDataDesaCommand:

    def __init__(self):
        self.db = db.connect()
        self.cursor = self.db.cursor()

    def get_token(self) -> Optional[str]:
        result = pom_login()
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

        for item in result["data"]:

            id_satudata = item["id"]  
            id_desa = item["kode_kelurahan"]  
            id_kecamatan = item["kode_kecamatan"]
            nama = item["nama_kelurahan"]
            tgl = fix_datetime(item["tanggal_pembaharuan"])

            # cek apakah desa sudah ada
            self.cursor.execute(
                "SELECT id_desa FROM tb_desa WHERE id_satudata=%s",
                (id_satudata,)
            )
            exists = self.cursor.fetchone()

            if exists:  # UPDATE
                sql = """
                    UPDATE tb_desa SET
                        id_desa=%s,
                        id_kecamatan=%s,
                        nama_desa=%s,
                        tanggal_pembaharuan=%s,
                        updated_at=%s
                    WHERE id_satudata=%s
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

            else:  # INSERT
                sql = """
                    INSERT INTO tb_desa (
                        id_desa, id_satudata, id_kecamatan,
                        nama_desa, tanggal_pembaharuan, updated_at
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

            self.db.commit()

    def run(self):
        print(colored("Worker progress Desa...", "green"))
        while True:
            print(colored("progress task desa...", "yellow"))
            self.sync_data()
            print(colored("Completed", "yellow"))
            time.sleep(5)


if __name__ == "__main__":
    SyncDataDesaCommand().run()
