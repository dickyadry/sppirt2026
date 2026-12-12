
from typing import Optional
from datetime import datetime
from time import time

from termcolor import colored

from helper_bpom import pom_login, pom_get_data
from mysql import Mysql as db


class SyncDataDesaCommand:

    def __init__(self):
        self.db = None
        self.cursor = None

    def fix_datetime(self, value: Optional[str]) -> Optional[str]:
        if not value:
            return None

        try:
            dt = datetime.fromisoformat(
                value.replace("Z", "+00:00")
            )

            return dt.strftime("%Y-%m-%d %H:%M:%S")

        except (ValueError, TypeError):
            return None

    def now(self):
        return datetime.now().strftime("%Y-%m-%d %H:%M:%S")

    def sync(self):

        start_time = time()

        # Login ke API BPOM
        print(colored("[INFO] Login ke API BPOM...", "cyan"))

        token = pom_login()

        if not token:
            raise Exception("Gagal mendapatkan token API BPOM")

        # Ambil data master kelurahan/desa
        print(colored(
            "[INFO] Mengambil data masterdata_kelurahan...",
            "cyan"
        ))

        response = pom_get_data(
            token,
            "masterdata_kelurahan"
        )

        if not response or "data" not in response:
            raise Exception("Response API tidak memiliki data")

        data = response["data"]

        if not isinstance(data, list):
            raise Exception("Format data API tidak valid")

        total = len(data)

        print(colored(
            f"[INFO] Total data dari API: {total:,}",
            "cyan"
        ))

        # Koneksi database
        self.db = db.connect()
        self.cursor = self.db.cursor()

        # Counter
        total_insert = 0
        total_update_satudata = 0
        total_update_desa = 0
        total_no_change = 0
        total_error = 0

        try:

            for index, item in enumerate(data, start=1):

                id_satudata = item.get("id")
                id_desa = item.get("kode_kelurahan")
                id_kecamatan = item.get("kode_kecamatan")
                nama_desa = item.get("nama_kelurahan")
                tanggal_pembaharuan = self.fix_datetime(
                    item.get("tanggal_pembaharuan")
                )

                # Validasi data wajib
                if not id_satudata or not id_desa:
                    total_error += 1

                    print(
                        f"[{index}/{total}] "
                        f"[SKIP] Data tidak lengkap: {item}",
                        flush=True
                    )

                    continue

                updated_at = self.now()

                # ==========================================
                # 1. CARI BERDASARKAN ID SATUDATA
                # ==========================================

                self.cursor.execute(
                    """
                    SELECT id_satudata
                    FROM tb_desa
                    WHERE id_satudata = %s
                    LIMIT 1
                    """,
                    (id_satudata,)
                )

                existing_satudata = self.cursor.fetchone()

                if existing_satudata:

                    # ======================================
                    # UPDATE BERDASARKAN ID SATUDATA
                    # ======================================

                    sql = """
                        UPDATE tb_desa
                        SET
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
                        nama_desa,
                        tanggal_pembaharuan,
                        updated_at,
                        id_satudata
                    )

                    affected_rows = self.cursor.execute(
                        sql,
                        params
                    )

                    if affected_rows > 0:
                        total_update_satudata += 1
                        status = "[UPDATE SATUDATA]"
                    else:
                        total_no_change += 1
                        status = "[NO CHANGE SATUDATA]"

                else:

                    # ======================================
                    # 2. CARI BERDASARKAN ID DESA
                    # ======================================

                    self.cursor.execute(
                        """
                        SELECT id_desa
                        FROM tb_desa
                        WHERE id_desa = %s
                        LIMIT 1
                        """,
                        (id_desa,)
                    )

                    existing_desa = self.cursor.fetchone()

                    if existing_desa:

                        # ==================================
                        # UPDATE BERDASARKAN ID DESA
                        # ==================================

                        sql = """
                            UPDATE tb_desa
                            SET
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
                            nama_desa,
                            tanggal_pembaharuan,
                            updated_at,
                            id_desa
                        )

                        affected_rows = self.cursor.execute(
                            sql,
                            params
                        )

                        if affected_rows > 0:
                            total_update_desa += 1
                            status = "[UPDATE ID DESA]"
                        else:
                            total_no_change += 1
                            status = "[NO CHANGE ID DESA]"

                    else:

                        # ==================================
                        # 3. INSERT DATA BARU
                        # ==================================

                        sql = """
                            INSERT INTO tb_desa (
                                id_satudata,
                                id_desa,
                                id_kecamatan,
                                nama_desa,
                                tanggal_pembaharuan,
                                created_at,
                                updated_at
                            ) VALUES (
                                %s, %s, %s, %s, %s, %s, %s
                            )
                        """

                        params = (
                            id_satudata,
                            id_desa,
                            id_kecamatan,
                            nama_desa,
                            tanggal_pembaharuan,
                            updated_at,
                            updated_at
                        )

                        self.cursor.execute(sql, params)

                        total_insert += 1
                        status = "[INSERT]"

                # ==========================================
                # PROGRESS
                # ==========================================

                percentage = (index / total) * 100 if total else 100

                print(
                    f"[{index}/{total}] "
                    f"{percentage:.2f}% | "
                    f"{status} | "
                    f"ID SATUDATA: {id_satudata} | "
                    f"ID DESA: {id_desa} | "
                    f"{nama_desa}",
                    flush=True
                )

                # ==========================================
                # COMMIT SETIAP 1.000 RECORD
                # ==========================================

                if index % 1000 == 0:
                    self.db.commit()

                    print(
                        colored(
                            f"[COMMIT] {index}/{total} "
                            f"data berhasil disimpan",
                            "green"
                        ),
                        flush=True
                    )

            # ==============================================
            # COMMIT SISA DATA
            # ==============================================

            self.db.commit()

            duration = time() - start_time

            # ==============================================
            # SUMMARY
            # ==============================================

            print("\n")
            print(colored(
                "========== HASIL SINKRONISASI DESA ==========",
                "green"
            ))

            print(f"Total data API       : {total:,}")
            print(f"Total INSERT         : {total_insert:,}")
            print(f"UPDATE SATUDATA      : {total_update_satudata:,}")
            print(f"UPDATE ID DESA       : {total_update_desa:,}")
            print(f"NO CHANGE            : {total_no_change:,}")
            print(f"SKIP / ERROR         : {total_error:,}")

            print(
                f"Durasi proses        : {duration:.2f} detik"
            )

            print(colored(
                "[SUCCESS] Sinkronisasi desa selesai",
                "green"
            ))

        except Exception as e:

            # Rollback hanya untuk transaksi setelah commit terakhir
            self.db.rollback()

            print(colored(
                f"[ERROR] Sinkronisasi gagal: {str(e)}",
                "red"
            ))

            raise

    def run(self):

        try:
            self.sync()

        except Exception as e:
            print(colored(
                f"[FATAL ERROR] {str(e)}",
                "red"
            ))

        finally:

            if self.cursor:
                self.cursor.close()

            if self.db:
                self.db.close()

            print(colored(
                "[INFO] Koneksi database ditutup",
                "cyan"
            ))


if __name__ == "__main__":
    command = SyncDataDesaCommand()
    command.run()
