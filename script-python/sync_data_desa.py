
from typing import Optional
from datetime import datetime
from time import time

from termcolor import colored

from helper_bpom import pom_login, pom_get_data
from mysql import Mysql as db


BATCH_SIZE = 1000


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
        self.db = None
        self.cursor = None

    # ======================================================
    # GET TOKEN
    # ======================================================

    def get_token(self) -> Optional[str]:

        result = pom_login()

        if not result:
            return None

        if isinstance(result, dict):
            return result.get("data", {}).get("access_token")

        return None

    # ======================================================
    # GET API DATA
    # ======================================================

    def get_api_data(self, token):

        result = pom_get_data(
            token,
            "masterdata_kelurahan"
        )

        if isinstance(result, dict):
            data = result.get("data")

        elif isinstance(result, list):
            data = result

        else:
            raise Exception(
                f"Format response API tidak dikenal: {type(result)}"
            )

        if not isinstance(data, list):
            raise Exception(
                "Response API tidak memiliki data dalam bentuk list"
            )

        return data

    # ======================================================
    # SYNC DATA
    # ======================================================

    def sync_data(self):

        start_time = time()

        print(colored(
            "\n========================================",
            "green"
        ))
        print(colored("WORKER SYNC DATA DESA", "green"))
        print(colored(
            "========================================",
            "green"
        ))

        # --------------------------------------------------
        # 1. LOGIN API
        # --------------------------------------------------

        print(colored(
            "\nMengambil token BPOM...",
            "cyan"
        ), flush=True)

        token = self.get_token()

        if not token:
            raise Exception("Gagal mendapatkan token BPOM")

        print(colored(
            "Token berhasil didapatkan.",
            "green"
        ), flush=True)

        # --------------------------------------------------
        # 2. AMBIL DATA API
        # --------------------------------------------------

        print(colored(
            "\nMengambil data master kelurahan dari API...",
            "cyan"
        ), flush=True)

        data = self.get_api_data(token)

        if not data:
            print(colored(
                "Tidak ada data desa untuk disinkronisasi.",
                "yellow"
            ), flush=True)
            return

        total_data = len(data)

        print(colored(
            f"Total data diterima: {total_data:,}",
            "cyan"
        ), flush=True)

        # --------------------------------------------------
        # 3. KONEKSI DATABASE
        # --------------------------------------------------

        self.db = db.connect()
        self.cursor = self.db.cursor()

        # --------------------------------------------------
        # 4. COUNTERS
        # --------------------------------------------------

        total_insert = 0

        total_update_satudata = 0
        total_update_desa = 0

        total_changed = 0
        total_no_change = 0
        total_skip = 0

        total_commits = 0

        print(colored(
            "\nMemulai proses sinkronisasi...\n",
            "green"
        ), flush=True)

        try:

            # ==============================================
            # LOOP DATA API
            # ==============================================

            for index, item in enumerate(data, start=1):

                id_satudata = item.get("id")
                id_desa = item.get("kode_kelurahan")
                id_kecamatan = item.get("kode_kecamatan")
                nama = item.get("nama_kelurahan")

                tanggal_pembaharuan = fix_datetime(
                    item.get("tanggal_pembaharuan")
                )

                updated_at = now()

                progress = (index / total_data) * 100

                # ------------------------------------------
                # VALIDASI
                # ------------------------------------------

                if (
                    id_satudata is None
                    or not id_desa
                    or not id_kecamatan
                    or not nama
                ):

                    total_skip += 1

                    print(
                        f"[{index}/{total_data}] "
                        f"[SKIP] Data tidak lengkap | "
                        f"ID SATUDATA: {id_satudata} | "
                        f"ID DESA: {id_desa}",
                        flush=True
                    )

                else:

                    # ======================================
                    # TAHAP 1: CEK ID SATUDATA
                    # ======================================

                    self.cursor.execute(
                        """
                        SELECT id_desa
                        FROM tb_desa
                        WHERE id_satudata = %s
                        LIMIT 1
                        """,
                        (id_satudata,)
                    )

                    exists = self.cursor.fetchone()

                    if exists:

                        # ----------------------------------
                        # UPDATE BERDASARKAN ID SATUDATA
                        # ----------------------------------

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
                            tanggal_pembaharuan,
                            updated_at,
                            id_satudata
                        )

                        affected_rows = self.cursor.execute(
                            sql,
                            params
                        )

                        total_update_satudata += 1

                        if affected_rows > 0:
                            total_changed += 1
                            status = colored(
                                "[UPDATE SATUDATA]",
                                "yellow"
                            )
                        else:
                            total_no_change += 1
                            status = colored(
                                "[NO CHANGE SATUDATA]",
                                "white"
                            )

                    else:

                        # ==================================
                        # TAHAP 2: CEK ID DESA
                        # ==================================

                        self.cursor.execute(
                            """
                            SELECT id_desa
                            FROM tb_desa
                            WHERE id_desa = %s
                            LIMIT 1
                            """,
                            (id_desa,)
                        )

                        exists = self.cursor.fetchone()

                        if exists:

                            # ------------------------------
                            # UPDATE BERDASARKAN ID DESA
                            # ------------------------------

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
                                tanggal_pembaharuan,
                                updated_at,
                                id_desa
                            )

                            affected_rows = self.cursor.execute(
                                sql,
                                params
                            )

                            total_update_desa += 1

                            if affected_rows > 0:
                                total_changed += 1
                                status = colored(
                                    "[UPDATE ID DESA]",
                                    "cyan"
                                )
                            else:
                                total_no_change += 1
                                status = colored(
                                    "[NO CHANGE ID DESA]",
                                    "white"
                                )

                        else:

                            # ==================================
                            # TAHAP 3: INSERT DATA BARU
                            # ==================================

                            sql = """
                                INSERT INTO tb_desa (
                                    id_desa,
                                    id_satudata,
                                    id_kecamatan,
                                    nama_desa,
                                    tanggal_pembaharuan,
                                    updated_at
                                ) VALUES (
                                    %s, %s, %s, %s, %s, %s
                                )
                            """

                            params = (
                                id_desa,
                                id_satudata,
                                id_kecamatan,
                                nama,
                                tanggal_pembaharuan,
                                updated_at
                            )

                            self.cursor.execute(sql, params)

                            total_insert += 1
                            total_changed += 1

                            status = colored(
                                "[INSERT]",
                                "green"
                            )

                    # --------------------------------------
                    # PROGRESS
                    # --------------------------------------

                    print(
                        f"[{index}/{total_data}] "
                        f"{progress:.2f}% | "
                        f"{status} | "
                        f"ID SATUDATA: {id_satudata} | "
                        f"ID DESA: {id_desa} | "
                        f"{nama}",
                        flush=True
                    )

                # ==========================================
                # COMMIT SETIAP 1.000 RECORD
                # ==========================================

                if index % BATCH_SIZE == 0:

                    self.db.commit()

                    total_commits += 1

                    print(
                        colored(
                            f"\n[COMMIT] {index}/{total_data} "
                            f"data berhasil disimpan "
                            f"| Total perubahan: {total_changed:,}",
                            "green"
                        ),
                        flush=True
                    )

            # ==============================================
            # COMMIT SISA DATA
            # ==============================================

            if total_data % BATCH_SIZE != 0:

                self.db.commit()

                total_commits += 1

                print(
                    colored(
                        f"\n[FINAL COMMIT] "
                        f"{total_data}/{total_data} data disimpan",
                        "green"
                    ),
                    flush=True
                )

            # ==============================================
            # SUMMARY
            # ==============================================

            elapsed_time = time() - start_time

            print("\n")

            print(colored(
                "========================================",
                "green"
            ))

            print(colored(
                "SINKRONISASI DESA SELESAI",
                "green"
            ))

            print(colored(
                "========================================",
                "green"
            ))

            print(f"Total data API              : {total_data:,}")
            print(f"Update berdasarkan satudata : {total_update_satudata:,}")
            print(f"Update berdasarkan id_desa  : {total_update_desa:,}")
            print(f"Total INSERT                : {total_insert:,}")
            print(f"Total data berubah          : {total_changed:,}")
            print(f"Total data tidak berubah    : {total_no_change:,}")
            print(f"Total data dilewati         : {total_skip:,}")
            print(f"Total commit                : {total_commits:,}")

            print(colored(
                "----------------------------------------",
                "green"
            ))

            print(
                f"Total data diproses         : "
                f"{total_insert + total_update_satudata + total_update_desa + total_skip:,}"
            )

            print(f"Waktu proses                : {elapsed_time:.2f} detik")

            print(colored(
                "========================================",
                "green"
            ))

        except Exception as e:

            # Rollback hanya transaksi sejak commit terakhir.
            self.db.rollback()

            print(colored(
                f"\nGagal sinkronisasi desa: {e}",
                "red"
            ), flush=True)

            raise

    # ======================================================
    # RUN
    # ======================================================

    def run(self):

        try:

            self.sync_data()

            print(colored(
                "\nCompleted",
                "green"
            ), flush=True)

        except Exception as e:

            print(colored(
                f"\n[FATAL ERROR] {e}",
                "red"
            ), flush=True)

        finally:

            if self.cursor:
                self.cursor.close()

            if self.db:
                self.db.close()

            print(colored(
                "[INFO] Koneksi database ditutup",
                "cyan"
            ), flush=True)


if __name__ == "__main__":

    command = SyncDataDesaCommand()
    command.run()
