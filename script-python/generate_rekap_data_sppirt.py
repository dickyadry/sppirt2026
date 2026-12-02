import json
from mysql import Mysql as db
import sys
from datetime import datetime
current_year = datetime.now().year

last_synced = str(datetime.now())[:19]

query = ' SELECT count(tb_pengajuan_sppirt.id_pengajuan) AS jumlah_sppirt_diajukan FROM tb_pengajuan_sppirt JOIN tb_user ON tb_pengajuan_sppirt.id_user=tb_user.id_user WHERE 1 LIMIT 1 '
con = db.connect()
cursor = con.cursor()
cursor.execute(query)
row = cursor.fetchone()
jumlah_sppirt_diajukan = row[0]

query = ' SELECT count(tb_pengajuan_sppirt.id_pengajuan) AS jumlah_sppirt_terbit FROM tb_pengajuan_sppirt JOIN tb_user ON tb_pengajuan_sppirt.id_user=tb_user.id_user WHERE status_pengajuan="2" LIMIT 1 '
con = db.connect()
cursor = con.cursor()
cursor.execute(query)
row = cursor.fetchone()
jumlah_sppirt_terbit = row[0]

query = ' SELECT count(tb_pengajuan_sppirt.id_pengajuan) AS jumlah_sppirt_dicabut FROM tb_pengajuan_sppirt JOIN tb_user ON tb_pengajuan_sppirt.id_user=tb_user.id_user WHERE status_pengajuan="3" OR status_ptsp_product="1" LIMIT 1 '
con = db.connect()
cursor = con.cursor()
cursor.execute(query)
row = cursor.fetchone()
jumlah_sppirt_dicabut = row[0]

query = "UPDATE tb_rekap_data_sppirt SET sppirt_diajukan = %s, sppirt_terbit = %s, sppirt_dicabut = %s, last_synced = %s WHERE id = 1"
val = (jumlah_sppirt_diajukan, jumlah_sppirt_terbit, jumlah_sppirt_dicabut, last_synced)
con = db.connect()
cursor = con.cursor()
cursor.execute(query, val)
con.commit()

print("[Generate] "+last_synced+": Update Rekap Data SPPIRT")


