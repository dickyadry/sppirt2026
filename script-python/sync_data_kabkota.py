import time
from typing import Optional
from datetime import datetime
from termcolor import colored
from helper_bpom import pom_login, pom_get_data
from mysql import Mysql as db


def fix_datetime(value: Optional[str]) -> Optional[str]:
    if not value:
        return None
    try:
        dt = datetime.fromisoformat(value.replace("Z", "+00:00"))
        return dt.strftime("%Y-%m-%d %H:%M:%S")
    except Exception:
        return None


def now() -> str:
    return datetime.now().strftime("%Y-%m-%d %H:%M:%S")


class SyncDataKabKotaCommand:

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

        result = pom_get_data(token, "masterdata_kabkota")
        if not result or "data" not in result:
            print(colored("Data tidak ditemukan / error API", "red"))
            return

        for item in result["data"]:
            id_satudata = item["id"]
            id_kota = item["kode_kabkota"]
            id_prov = item["kode_provinsi"]
            nama = item["nama_kabkota"]
            tgl = fix_datetime(item["tanggal_pembaharuan"])

            # cek apakah ada data berdasarkan id_kota
            self.cursor.execute("SELECT id_kota FROM tb_kota WHERE id_satudata=%s", (id_satudata,))
            exists = self.cursor.fetchone()

            if exists:  # UPDATE
                sql = """
                    UPDATE tb_kota SET
                        id_kota=%s,
                        id_prov=%s,
                        nama_kota=%s,
                        tanggal_pembaharuan=%s,
                        updated_at=%s
                    WHERE id_satudata=%s
                """
                params = (id_kota, id_prov, nama, tgl, now(), id_satudata)
                self.cursor.execute(sql, params)

            else: 
                sql = """
                    INSERT INTO tb_kota (
                        id_kota, id_kota_old, id_satudata, id_prov,
                        nama_kota, tanggal_pembaharuan, updated_at
                    ) VALUES (%s, %s, %s, %s, %s, %s, %s)
                """
                params = (
                    id_kota,
                    id_kota,
                    id_satudata,
                    id_prov,
                    nama,
                    tgl,
                    now()
                )
                self.cursor.execute(sql, params)

            self.db.commit()

    def run(self):
        print(colored("Worker progress...", "green"))
        while True:
            print(colored("progress task kab/kota...", "yellow"))
            self.sync_data()
            print(colored("Completed", "yellow"))
            time.sleep(5)


if __name__ == "__main__":
    SyncDataKabKotaCommand().run()
