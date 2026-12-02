import json
from mysql import Mysql as db
import sys
from datetime import datetime
current_year = datetime.now().year

for x in range(2):

    year = current_year - x

    con = db.connect()
    cursor = con.cursor()
    cursor.execute(' DELETE FROM tb_report_verifikasi WHERE tahun="'+str(year)+'" ')
    con.commit()

    query = ' SELECT tb_kota.id_prov, tb_kota.id_kota FROM tb_provinsi JOIN tb_kota ON tb_provinsi.id_prov=tb_kota.id_prov '
    con = db.connect()
    cursor = con.cursor()
    cursor.execute(query)
    datas = cursor.fetchall()
    for value in datas:

        id_prov = value[0]
        id_kota = value[1]
        
        query = ' SELECT count(tb_user.id_user) AS total_pelaku_usaha FROM tb_user WHERE id_prov="'+str(id_prov)+'" AND id_kota="'+str(id_kota)+'" AND YEAR(tb_user.created_at)="'+str(year)+'" AND id_role=2 AND is_active="1" AND no_urut_pelaku_usaha!="" LIMIT 1 '
        con = db.connect()
        cursor = con.cursor()
        cursor.execute(query)
        row = cursor.fetchone()
        total_pelaku_usaha = row[0]


        query = ' SELECT count(tb_pengajuan_sppirt.id_pengajuan) AS jumlah_sppirt_terbit FROM tb_pengajuan_sppirt JOIN tb_user ON tb_pengajuan_sppirt.id_user=tb_user.id_user WHERE id_prov="'+str(id_prov)+'" AND id_kota="'+str(id_kota)+'" AND YEAR(tb_pengajuan_sppirt.created_at)="'+str(year)+'" AND status_pengajuan="2" LIMIT 1 '
        con = db.connect()
        cursor = con.cursor()
        cursor.execute(query)
        row = cursor.fetchone()
        jumlah_sppirt_terbit = row[0]


        query = ' SELECT count(tb_pengajuan_sppirt.id_pengajuan) AS jumlah_halal FROM tb_pengajuan_sppirt JOIN tb_input_label_produk ON tb_input_label_produk.id_pengajuan=tb_pengajuan_sppirt.id_pengajuan JOIN tb_user ON tb_pengajuan_sppirt.id_user=tb_user.id_user WHERE id_prov="'+str(id_prov)+'" AND id_kota="'+str(id_kota)+'" AND YEAR(tb_pengajuan_sppirt.created_at)="'+str(year)+'" AND halal="1" LIMIT 1 '
        con = db.connect()
        cursor = con.cursor()
        cursor.execute(query)
        row = cursor.fetchone()
        jumlah_halal = row[0]


        query = ' SELECT count(tb_pengajuan_sppirt.id_pengajuan) AS produk_diverifikasi FROM tb_pengajuan_sppirt JOIN tb_user ON tb_pengajuan_sppirt.id_user=tb_user.id_user WHERE id_prov="'+str(id_prov)+'" AND id_kota="'+str(id_kota)+'" AND YEAR(tb_pengajuan_sppirt.tanggal_verifikasi_product)="'+str(year)+'" AND status_verifikasi_product!="3" LIMIT 1 '
        con = db.connect()
        cursor = con.cursor()
        cursor.execute(query)
        row = cursor.fetchone()
        produk_diverifikasi = row[0]


        query = ' SELECT count(tb_pengajuan_sppirt.id_pengajuan) AS label_diverifikasi FROM tb_pengajuan_sppirt JOIN tb_user ON tb_pengajuan_sppirt.id_user=tb_user.id_user WHERE id_prov="'+str(id_prov)+'" AND id_kota="'+str(id_kota)+'" AND YEAR(tb_pengajuan_sppirt.tanggal_verifikasi_label)="'+str(year)+'" AND status_verifikasi_label!="3" LIMIT 1 '
        con = db.connect()
        cursor = con.cursor()
        cursor.execute(query)
        row = cursor.fetchone()
        label_diverifikasi = row[0]


        query = ' SELECT count(tb_user.id_user) AS pkp_diverifikasi FROM tb_user WHERE id_prov="'+str(id_prov)+'" AND id_kota="'+str(id_kota)+'" AND YEAR(tb_user.tanggal_verifikasi_pkp)="'+str(year)+'" AND id_role=2 AND is_active="1" AND status_verifikasi_pkp="1" AND no_urut_pelaku_usaha!="" LIMIT 1 '
        con = db.connect()
        cursor = con.cursor()
        cursor.execute(query)
        row = cursor.fetchone()
        pkp_diverifikasi = row[0]


        query = ' SELECT count(tb_user.id_user) AS sarana_diverifikasi FROM tb_user WHERE id_prov="'+str(id_prov)+'" AND id_kota="'+str(id_kota)+'" AND YEAR(tb_user.tanggal_verifikasi_cara_pembuatan)="'+str(year)+'" AND id_role=2 AND is_active="1" AND status_verifikasi_cara_pembuatan="1" AND no_urut_pelaku_usaha!="" LIMIT 1 '
        con = db.connect()
        cursor = con.cursor()
        cursor.execute(query)
        row = cursor.fetchone()
        sarana_diverifikasi = row[0]


        query = ' SELECT count(tb_pengajuan_sppirt.id_pengajuan) AS jumlah_pemenuhan_komitmen FROM tb_pengajuan_sppirt JOIN tb_user ON tb_pengajuan_sppirt.id_user=tb_user.id_user WHERE id_prov="'+str(id_prov)+'" AND id_kota="'+str(id_kota)+'" AND YEAR(tb_pengajuan_sppirt.tanggal_pemenuhan_komitmen)="'+str(year)+'" AND tb_pengajuan_sppirt.status_verifikasi_product="1" AND tb_pengajuan_sppirt.status_verifikasi_label="1" AND tb_user.status_verifikasi_pkp="1" AND tb_user.status_verifikasi_cara_pembuatan="1" AND status_pengajuan="2" LIMIT 1 '
        con = db.connect()
        cursor = con.cursor()
        cursor.execute(query)
        row = cursor.fetchone()
        jumlah_pemenuhan_komitmen = row[0]


        query = "INSERT INTO tb_report_verifikasi (tahun, id_prov, id_kota, total_pelaku_usaha, jumlah_sppirt_terbit, jumlah_halal, produk_diverifikasi, label_diverifikasi, pkp_diverifikasi, sarana_diverifikasi, jumlah_pemenuhan_komitmen) VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s)"
        val = (year, id_prov, id_kota, total_pelaku_usaha, jumlah_sppirt_terbit, jumlah_halal, produk_diverifikasi, label_diverifikasi, pkp_diverifikasi, sarana_diverifikasi, jumlah_pemenuhan_komitmen)
        con = db.connect()
        cursor = con.cursor()
        cursor.execute(query, val)
        con.commit()


        print('<Data>: {} '.format(val))
        print("[Generate] "+str(datetime.now())[:19]+": Insert report verifikasi success")


