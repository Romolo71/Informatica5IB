<?php

$html = file_get_contents('https://www.itiszuccante.edu.it/&#39;);


$dom = new DomDocument();
@$dom->loadHTML($html);
$xpath = new DOMXpath($dom);
$nodes = $xpath->query('//img/@src'); //It returns DOMNodeList


foreach ($nodes as $node ) {
    print $node->nodeValue . "\n";
}
?>