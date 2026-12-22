drop table if exists plante_commande ;
drop table if exists plante_fournisseur ; 
drop table if exists plante ;
drop TABLE IF EXISTS commande ;
drop table if exists fournisseur ; 
DROP TABLE if exists categorie ;
DROP TABLE if exists client ; 


CREATE TABLE categorie (
    id int AUTO_INCREMENT PRIMARY KEY  ,
    nom varchar(50) not null  UNIQUE 
);
CREATE TABLE client (
    id int AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR (50) NOT null ,
    ville VARCHAR (50) ,
    telephone VARCHAR (15) ,
    email VARCHAR (50) UNIQUE NOT NULL  
) ; 
CREATE TABLE fournisseur (
    id INT AUTO_INCREMENT  primary key ,
    nom VARCHAR(50) NOT NULL ,
    ville VARCHAR(50) ,
    telephone VARCHAR (15) 
);
CREATE TABLE plante (
 id INT AUTO_INCREMENT PRIMARY KEY ,
 nom VARCHAR(50) NOT NULL  ,
 categorie int  not null ,
 prix decimal (8,2)  NOT NULL  CHECK (prix > 0),
 stock int not null CHECK(stock  >= 0) ,
 seuil_alerte INT NOT NULL ,
 CONSTRAINT fk_plant  FOREIGN KEY (categorie)  REFERENCES  categorie (id)
);
CREATE TABLE commande (
    id INT AUTO_INCREMENT PRIMARY KEY  , 
    date_commande DATE NOT NULL , 
    status_commande ENUM('en_attente' , 'livree' , 'annulee')  DEFAULT 'en_attente' ,
    client_id INT NOT NULL ,
    CONSTRAINT fk_client FOREIGN KEY  (client_id) REFERENCES  client(id) 
) ;

CREATE TABLE plante_fournisseur (
    plante_id INT NOT NULL , 
    fournisseur_id INT NOT NULL , 
    prix_achat DECIMAL (8,2) NOT NULL CHECK (prix_achat > 0) ,
    CONSTRAINT fk_plante_id_pf FOREIGN KEY (plante_id) references plante(id),
    CONSTRAINT fk_fournisseur_id_pf FOREIGN KEY  (fournisseur_id) REFERENCES fournisseur(id),
    CONSTRAINT PK_fournisseur_plante PRIMARY KEY (fournisseur_id , plante_id) 
);
CREATE TABLE plante_commande (
 plante_id INT NOT NULL , 
 commande_id INT NOT NULL , 
 quantite INT NOT NULL CHECK(quantite > 0) , 
 prix_unitaire decimal(8,2) NOT NULL CHECK (prix_unitaire > 0 ),
 CONSTRAINT fk_plante_id_pc FOREIGN KEY (plante_id) REFERENCES plante(id),
 CONSTRAINT fk_commande_id_pc FOREIGN KEY (commande_id)  REFERENCES commande(id),
 CONSTRAINT PK_plante_commande PRIMARY KEY ( commande_id , plante_id )
);