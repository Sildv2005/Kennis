<?php
require 'db_connectie.php';

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_FILES['xmlfile'])) {
    $xml = simplexml_load_file($_FILES['xmlfile']['tmp_name']);
    if (!$xml) die("Ongeldig XML-bestand.");

    $xml->registerXPathNamespace('qti','http://www.imsglobal.org/xsd/imsqti_v2p1');

    $vraag = (string)$xml->xpath('//qti:itemBody/qti:div/qti:p')[0];
    $correct = (string)$xml->responseDeclaration->correctResponse->value;

    // categorie ophalen uit XML (titel gebruiken)
    $catName = (string)$xml['title'];
    if ($catName==="") $catName="Algemeen";
    $stmt=$mysqli->prepare("INSERT IGNORE INTO categories (name, subcategory, folder_guid) VALUES (?, '', '')");
    $stmt->bind_param("s",$catName);
    $stmt->execute();
    $catId=$mysqli->insert_id ?: $mysqli->query("SELECT id FROM categories WHERE name='".$mysqli->real_escape_string($catName)."'")->fetch_assoc()['id'];

    // vraag opslaan
    $qid=null;
    $idval=uniqid("xml_");
    $stmt=$mysqli->prepare("INSERT INTO questions (identifier, question_text, category_id) VALUES (?,?,?)");
    $stmt->bind_param("ssi",$idval,$vraag,$catId);
    $stmt->execute();
    $qid=$mysqli->insert_id;

    // antwoorden opslaan
    foreach ($xml->xpath('//qti:choiceInteraction/qti:simpleChoice') as $c) {
        $ident=(string)$c['identifier'];
        $text=trim((string)$c);
        $isc=($ident===$correct)?1:0;
        $stmt=$mysqli->prepare("INSERT INTO choices (question_id, identifier, choice_text, is_correct) VALUES (?,?,?,?)");
        $stmt->bind_param("issi",$qid,$ident,$text,$isc);
        $stmt->execute();
    }

    header("Location: cms.php?msg=import_ok");
    exit;
}
