select p.* , c.nom as nom_categorie from plante p join categorie c on p.categorie = c.id order by p.nom; 
-- 2
SELECT * from plante  where  stock <= seuil_alerte ; 
-- 3
SELECT c.nom ,COUNT(p.id) as nombre_plante from plante p right join categorie c on p.categorie = c.id 
group by c.nom ;
-- 4 
SELECT c.nom , SUM(p.prix*p.stock) as valeur_stock from categorie c left join plante p on c.id = p.categorie  group by c.nom;
--5
SELECT p.* from plante p left join plante_commande pc on p.id = pc.plante_id where  pc.plante_id IS NULL ;
--6
SELECT c.* from client c left join commande cmd on c.id =  cmd.client_id where cmd.client_id IS NULL ;
--7
SELECT pc.commande_id , pc.plante_id , pc.quantite , (pc.prix_unitaire*pc.quantite) as sous_totaux from plante_commande pc ;
--8
SELECT commande_id , SUM(quantite*prix_unitaire) as total from plante_commande  group by commande_id ;
--9
SELECT c.ville , SUM(pc.prix_unitaire*pc.quantite) AS chiffre_daffaire from client c 
left join commande cmd on c.id = cmd.client_id 
left join plante_commande pc on cmd.id = pc.commande_id   
where cmd.status_commande = 'livree'
group by c.ville;
--10


















select c.ville , SUM(pc.quantite*pc.prix_unitaire) as total 
from client c 
left join commande cmd  on c.id
 left join plante_commande pc on cmd.id 
where cmd.status_commande = 'livree'
group by c.ville
having total > 15000 ;















select c.nom , SUM(pc.prix_unitaire*pc.quantite) as chiffre_daffaire 
from categorie c  
left join plante p on c.id =p.categorie
left join plante_commande pc on  p.id=pc.plante_id
left join commande cmd on  pc.commande_id = cmd.id

where cmd.status_commande = 'livree'
group by c.nom
order by chiffre_daffaire  desc;

