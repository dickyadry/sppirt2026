import json
from mysql import Mysql as db
import sys
from datetime import datetime
current_year = datetime.now().year

for x in range(6):

    year = current_year - x

    con = db.connect()
    cursor = con.cursor()
    cursor.execute(' DELETE FROM tb_report_penerbitan_sppirt WHERE tahun="'+str(year)+'" ')
    con.commit()

    query = ' SELECT tb_kota.id_prov, tb_kota.id_kota FROM tb_provinsi JOIN tb_kota ON tb_provinsi.id_prov=tb_kota.id_prov '
    con = db.connect()
    cursor = con.cursor()
    cursor.execute(query)
    datas = cursor.fetchall()
    for value in datas:

        id_prov = value[0]
        id_kota = value[1]
        
        query = ' SELECT count(tb_pengajuan_sppirt.id_pengajuan) AS jumlah_sppirt_terbit FROM tb_pengajuan_sppirt JOIN tb_user ON tb_pengajuan_sppirt.id_user=tb_user.id_user WHERE id_prov="'+str(id_prov)+'" AND id_kota="'+str(id_kota)+'" AND YEAR(tb_pengajuan_sppirt.created_at)="'+str(year)+'" AND status_pengajuan="2" LIMIT 1 '
        con = db.connect()
        cursor = con.cursor()
        cursor.execute(query)
        row = cursor.fetchone()
        total_pirt_terbit = row[0]

        query = ' SELECT count(tb_pengajuan_sppirt.id_pengajuan) AS jumlah_sppirt_terbit FROM tb_pengajuan_sppirt JOIN tb_user ON tb_pengajuan_sppirt.id_user=tb_user.id_user WHERE id_prov="'+str(id_prov)+'" AND id_kota="'+str(id_kota)+'" AND YEAR(tb_pengajuan_sppirt.created_at)="'+str(year)+'" AND status_pengajuan="0" LIMIT 1 '
        con = db.connect()
        cursor = con.cursor()
        cursor.execute(query)
        row = cursor.fetchone()
        total_usulan_ditolak = row[0]

        query = ' SELECT count(tb_pengajuan_sppirt.id_pengajuan) AS jumlah_sppirt_terbit FROM tb_pengajuan_sppirt JOIN tb_user ON tb_pengajuan_sppirt.id_user=tb_user.id_user WHERE id_prov="'+str(id_prov)+'" AND id_kota="'+str(id_kota)+'" AND YEAR(tb_pengajuan_sppirt.created_at)="'+str(year)+'" AND status_pengajuan="1" LIMIT 1 '
        con = db.connect()
        cursor = con.cursor()
        cursor.execute(query)
        row = cursor.fetchone()
        total_usulan_ditangguhkan = row[0]

        query = ' SELECT count(tb_pengajuan_sppirt.id_pengajuan) AS jumlah_sppirt_terbit FROM tb_pengajuan_sppirt JOIN tb_user ON tb_pengajuan_sppirt.id_user=tb_user.id_user WHERE id_prov="'+str(id_prov)+'" AND id_kota="'+str(id_kota)+'" AND YEAR(tb_pengajuan_sppirt.created_at)="'+str(year)+'" AND (status_pengajuan="3" OR status_ptsp_product="1") LIMIT 1 '
        con = db.connect()
        cursor = con.cursor()
        cursor.execute(query)
        row = cursor.fetchone()
        total_usulan_dibatalkan = row[0]


        query = "INSERT INTO tb_report_penerbitan_sppirt (tahun, id_prov, id_kota, total_pirt_terbit, total_usulan_ditolak, total_usulan_ditangguhkan, total_usulan_dibatalkan) VALUES (%s, %s, %s, %s, %s, %s, %s)"
        val = (year, id_prov, id_kota, total_pirt_terbit, total_usulan_ditolak, total_usulan_ditangguhkan, total_usulan_dibatalkan)
        con = db.connect()
        cursor = con.cursor()
        cursor.execute(query, val)
        con.commit()

        print('<Data>: {} '.format(val))
        print("[Generate] "+str(datetime.now())[:19]+": Insert report verifikasi success")


