import os
import time
from typing import Optional
from datetime import datetime
from termcolor import colored
from dotenv import load_dotenv
from helper_bpom import pom_login, pom_get_data
from mysql import Mysql as db

load_dotenv()

def fix_datetime(value: Optional[str]) -> Optional[str]:
    """
    Convert ISO8601 datetime (2025-03-06T14:22:57.000Z)
    to MySQL DATETIME format (2025-03-06 14:22:57)
    """
    if not value:
        return None

    try:
        dt = datetime.fromisoformat(value.replace("Z", "+00:00"))
        return dt.strftime("%Y-%m-%d %H:%M:%S")
    except Exception:
        return None


class SyncDataUnitKerjaCommand:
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

        result = pom_get_data(token, "masterdata_unitkerja_bpom")

        if not result or "data" not in result:
            print(colored("Data tidak ditemukan / error API", "red"))
            return

        for item in result["data"]:

            self.cursor.execute("SELECT id FROM tb_unit_kerja WHERE id=%s", (item["id"],))
            exists = self.cursor.fetchone()

            payload = (
                item["kode_unit"], item["kode_bpom"], item["kode_bkn"], item["kode_anggaran"],
                item["nama_unit"], item["lat"], item["lng"], item["alamat"], item["email"],
                item["kode_provinsi"], item["kode_kabkota"], item["tipe_unit"], item["versi"],
                item["keterangan"], fix_datetime(item["tanggal_pembaharuan"])  # <= FIXED
            )

            if exists:
                sql = """
                    UPDATE tb_unit_kerja SET
                        kode_unit=%s, kode_bpom=%s, kode_bkn=%s, kode_anggaran=%s,
                        nama_unit=%s, lat=%s, lng=%s, alamat=%s, email=%s,
                        kode_provinsi=%s, kode_kabkota=%s, tipe_unit=%s, versi=%s,
                        keterangan=%s, tanggal_pembaharuan=%s
                    WHERE id=%s
                """
                self.cursor.execute(sql, payload + (item["id"],))
            else:
                sql = """
                    INSERT INTO tb_unit_kerja (
                        id, kode_unit, kode_bpom, kode_bkn, kode_anggaran, nama_unit, lat, lng,
                        alamat, email, kode_provinsi, kode_kabkota, tipe_unit, versi, keterangan,
                        tanggal_pembaharuan
                    ) VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s)
                """
                self.cursor.execute(sql, (item["id"],) + payload)

            self.db.commit()

    def run(self):
        print(colored("Worker progress...", "green"))

        while True:
            print(colored("progress task...", "yellow"))
            self.sync_data()
            print(colored("Completed", "yellow"))
            time.sleep(5)


if __name__ == "__main__":
    SyncDataUnitKerjaCommand().run()
