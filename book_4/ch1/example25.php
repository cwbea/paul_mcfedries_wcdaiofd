<pre>
    <?php
        $counter = 0;
        do {
            $randoms[$counter] = rand(1, 100);
            $counter++;
        } while ($counter < 12);
        print_r($randoms);
    ?>
</pre>