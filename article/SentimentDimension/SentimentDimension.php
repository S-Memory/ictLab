<?php
require 'vendor/autoload.php';
Use Sentiment\Analyzer;
$analyzer = new Analyzer();

$output_score = $analyzer->getSentiment("David is smart, handsome, and funny.");
unset($output_score['compound']);
$sentimentDim = array_search(max($output_score),$output_score);

print_r($sentimentDim);

?>
