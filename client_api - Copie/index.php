
<!DOCTYPE html>
<html lang="fr">
<head>
<title>client with curl</title>
</head>
<body> 

<?php

	$url_api = "http://localhost:8000/api/etudiants";

	$ch = curl_init();
	
	curl_setopt($ch, CURLOPT_URL, $url_api);

	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);

	$infos = json_decode(curl_exec($ch));


  if (is_array($infos) && count($infos) > 0) { ?>
		<table border='1'>
			<tr>
				<th>prenom_etu</th><th>nom_etu</th><th>code_etu</th><th>ine</th><th>code_bu</th><th>email_ugb</th><th>date_naiss_etu</th><th>
				lieu_naiss_etu</th><th>sexe</th><th>adresse_etu</th><th>telephone_etu</th><th>email_perso_etu</th>
			</tr>
	
	<?php for($i=0;$i<count($infos);$i++){ ?>
	
		<tr>
		
			<td><?php echo $infos[$i]->prenom_etu  ?></td>
			<td><?php echo $infos[$i]->nom_etu  ?></td>
			<td><?php echo $infos[$i]->code_etu  ?></td>
			<td><?php echo $infos[$i]->ine  ?></td>
			<td><?php echo $infos[$i]->code_bu  ?></td>
			<td><?php echo $infos[$i]->email_ugb  ?></td>
			<td><?php echo $infos[$i]->date_naiss_etu  ?></td>
			<td><?php echo $infos[$i]->lieu_naiss_etu  ?></td>
			<td><?php echo $infos[$i]->sexe  ?></td>
			<td><?php echo $infos[$i]->adresse_etu  ?></td>
			<td><?php echo $infos[$i]->telephone_etu  ?></td>
			<td><?php echo $infos[$i]->email_perso_etu  ?></td>
		
		</tr>
	
	<?php	} ?>

		</table> 
	<?php }	?>
	

	
	
</body>

</html>