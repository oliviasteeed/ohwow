<?php

//get lyrics from db
    function getPostData(){
        global $db;
        $array = []; 
        $query_str = "SELECT post_id, date, text, images FROM post ORDER BY date DESC";
        $result = $db->query($query_str); 

        while ($row = $result->fetch_array()) {   
            array_push($array, $row);
        };

        return $array;
    }

    ?>