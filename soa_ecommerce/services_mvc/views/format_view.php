<?php
function renderFormat($data, $format = 'json', $rootName = 'reponse', $itemName = 'item') {
    if ($format === 'xml') {
        header("Content-Type: text/xml; charset=UTF-8");
        $xml = new SimpleXMLElement("<$rootName/>");

        if (isset($data[0]) && is_array($data[0])) {
            foreach ($data as $row) {
                $child = $xml->addChild($itemName);
                foreach ($row as $k => $v) {
                    $child->addChild($k, htmlspecialchars((string)$v));
                }
            }
        } else {
            foreach ($data as $k => $v) {
                $xml->addChild($k, htmlspecialchars((string)$v));
            }
        }
        echo $xml->asXML();
    } else {
        header("Content-Type: application/json; charset=UTF-8");
        echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}