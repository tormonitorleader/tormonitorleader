

CREATE DATABASE sarana_gladi;

CREATE TABLE admin(
	id_admin int AUTO_INCREMENT PRIMARY KEY,
    nama_admin varchar(50) not null,
    username varchar (20) not null,
    password varchar(255) not null
);

 CREATE table siswa (
 	id_siswa int AUTO_INCREMENT PRIMARY KEY,
     nisn varchar (20) not null,
     nama_siswa varchar (50) not null,
     kelas varchar (50) not null,
     jurusan varchar (50) not null,
     password varchar (255) not null
 );

CREATE table kategori(
    id_kategori int AUTO_INCREMENT PRIMARY KEY,
    ket_kategori varchar (255) not null
);

create table aspirasi (
	id_aspirasi int AUTO_INCREMENT PRIMARY KEY,
    	id_siswa int,
    	nisn varchar(50) not null,
    	id_kategori int,
    	deskripsi varchar (255) not null,
    	tanggal_pengajuan datetime,
    	status varchar (50) not null,
    	feedback varchar (255) not null,
    	tanggal_tanggapan datetime
    
);
