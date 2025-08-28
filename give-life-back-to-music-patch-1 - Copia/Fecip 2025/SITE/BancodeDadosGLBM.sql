create table cadastros (
NomeUsua varchar(25) not null,
email varchar(25) primary key,
senha int not null
);

insert into cadastros (NomeUsua, email, senha) values
('Dandara', 'dandaracv@gmail.com', 1234);
select * from cadastros
