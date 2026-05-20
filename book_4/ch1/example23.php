<pre>
    <?php
        $counter = 1;
        while ($counter <= 12) {
            $randoms[$counter - 1] = rand(1, 100);
            $counter++;
        }
        print_r($randoms);
    ?>
</pre>