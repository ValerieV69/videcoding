<?php
/**
 * Analyse une URL et extrait les données structurées
 * 
 * @param string $url L'URL à analyser
 * @return array Tableau des données structurées trouvées
 */
function analyzeUrl($url) {
    $results = [];
    
    // Récupérer le contenu de l'URL
    $html = @file_get_contents($url);
    
    if ($html === false) {
        return [];
    }
    
    // Créer un objet DOM pour parser le HTML
    $dom = new DOMDocument;
    @$dom->loadHTML($html, LIBXML_NOERROR);
    
    // 1. Extraire le JSON-LD (script type="application/ld+json")
    $xpath = new DOMXPath($dom);
    $jsonLdScripts = $xpath->query('//script[@type="application/ld+json"]');
    
    foreach ($jsonLdScripts as $script) {
        $json = json_decode($script->nodeValue, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            $results[] = $json;
        }
    }
    
    // 2. Extraire les microdonnées (itemscope, itemtype, etc.)
    $microdata = extractMicrodata($dom);
    if (!empty($microdata)) {
        $results = array_merge($results, $microdata);
    }
    
    // 3. Extraire les meta tags Open Graph
    $openGraph = extractOpenGraph($dom);
    if (!empty($openGraph)) {
        $results[] = ['_type' => 'opengraph', 'data' => $openGraph];
    }
    
    return $results;
}

/**
 * Extrait les microdonnées d'un document DOM
 */
function extractMicrodata($dom) {
    $data = [];
    $xpath = new DOMXPath($dom);
    
    // Trouver tous les éléments avec un itemscope
    $items = $xpath->query('//*[@itemscope]');
    
    foreach ($items as $item) {
        $itemData = [];
        
        // Récupérer le type d'item
        if ($item->hasAttribute('itemtype')) {
            $itemData['@type'] = $item->getAttribute('itemtype');
        }
        
        // Récupérer les propriétés de l'item
        $properties = $xpath->query('.//*[@itemprop]', $item);
        foreach ($properties as $prop) {
            $propName = $prop->getAttribute('itemprop');
            $propValue = '';
            
            if ($prop->hasAttribute('content')) {
                $propValue = $prop->getAttribute('content');
            } else if ($prop->hasAttribute('src')) {
                $propValue = $prop->getAttribute('src');
            } else if ($prop->hasAttribute('href')) {
                $propValue = $prop->getAttribute('href');
            } else {
                $propValue = $prop->nodeValue;
            }
            
            // Gérer les propriétés imbriquées
            if ($prop->hasAttribute('itemscope')) {
                $nested = extractMicrodata(new DOMDocument('1.0', 'UTF-8'));
                if (!empty($nested)) {
                    $propValue = $nested[0];
                }
            }
            
            if (isset($itemData[$propName])) {
                if (!is_array($itemData[$propName])) {
                    $itemData[$propName] = [$itemData[$propName]];
                }
                $itemData[$propName][] = $propValue;
            } else {
                $itemData[$propName] = $propValue;
            }
        }
        
        $data[] = $itemData;
    }
    
    return $data;
}

/**
 * Extrait les métadonnées OpenGraph d'un document DOM
 */
function extractOpenGraph($dom) {
    $ogData = [];
    $xpath = new DOMXPath($dom);
    
    $metaTags = $xpath->query('//meta[starts-with(@property, "og:")]');
    
    foreach ($metaTags as $tag) {
        $property = str_replace('og:', '', $tag->getAttribute('property'));
        $content = $tag->getAttribute('content');
        
        // Gérer les propriétés structurées comme og:image:width
        $keys = explode(':', $property);
        $current = &$ogData;
        
        for ($i = 0; $i < count($keys) - 1; $i++) {
            $key = $keys[$i];
            if (!isset($current[$key])) {
                $current[$key] = [];
            }
            $current = &$current[$key];
        }
        
        $current[$keys[count($keys) - 1]] = $content;
    }
    
    return $ogData;
}

/**
 * Fonction utilitaire pour afficher de manière lisible un tableau
 */
function prettyPrint($data) {
    echo '<pre>' . htmlspecialchars(print_r($data, true)) . '</pre>';
}
?>
