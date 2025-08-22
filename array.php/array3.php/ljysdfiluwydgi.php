<?php
     

      $na1 = $_POST['n1'];
      $na2 = $_POST['n2'];
      $na3 = $_POST['n3'];

  function media($n1,$n2,$n3) {
    $media = ($n1 + $n2 + $n3) / 3;
    echo "sua media e: $media";

  }
   function media