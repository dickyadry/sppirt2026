# import mysql.connector
# from mysql.connector import Error
import pymysql
import sys

class Mysql:
    
	@staticmethod
	def connect():
		connection = pymysql.connect(host='localhost', database='sppirt', user='root', password='12345678')
		return connection
