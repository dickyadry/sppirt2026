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
    return datetime.now().strftime("%Y-%m-%d %H:%M:%S")


class SyncDataKecamatanCommand:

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

        result = pom_get_data(token, "masterdata_kecamatan")
        if not result or "data" not in result:
            print(colored("Data tidak ditemukan / error API", "red"))
            return

        for item in result["data"]:

            id_satudata = item["id"]
            id_kecamatan = item["kode_kecamatan"]
            id_kota = item["kode_kabkota"]
            nama = item["nama_kecamatan"]
            tgl = fix_datetime(item["tanggal_pembaharuan"])

            # cek apakah sudah ada
            self.cursor.execute(
                "SELECT id_kecamatan FROM tb_kecamatan WHERE id_satudata=%s",
                (id_satudata,)
            )
            exists = self.cursor.fetchone()

            if exists:
                sql = """
                    UPDATE tb_kecamatan SET
                        id_kecamatan=%s,
                        id_kota=%s,
                        id_kota_old=%s,
                        nama_kecamatan=%s,
                        tanggal_pembaharuan=%s,
                        updated_at=%s
                    WHERE id_satudata=%s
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

            else:
                sql = """
                    INSERT INTO tb_kecamatan (
                        id_kecamatan, id_satudata, id_kota, id_kota_old
                        nama_kecamatan, tanggal_pembaharuan, updated_at
                    ) VALUES (%s, %s, %s, %s, %s, %s)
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

            self.db.commit()

    def run(self):
        print(colored("Worker progress Kecamatan...", "green"))
        print(colored("progress task kecamatan...", "yellow"))
        self.sync_data()
        print(colored("Completed", "yellow"))


if __name__ == "__main__":
    SyncDataKecamatanCommand().run()
