<?php
$address = get_option('mademoiselle_address');
$phone   = get_option('mademoiselle_phone');
$email   = get_option('mademoiselle_email');
?>

<div class="contact-info-wrapper text-center">

    <?php if (!empty($address)) {
        ?>
        <p class="mb-3 contact-info-data animation" data-animation="slideUp">
            <?php echo $address; ?>
        </p>
    <?php 
    } 
    ?>

    <?php if (!empty($phone)) { 
        ?>
        <a href="tel:<?php echo $phone; ?>"
           class="contact-info-data d-block mb-3 animation" data-animation="slideUp" data-delay="0.2s">
            <?php echo $phone;?>
        </a>
    <?php 
    } 
    ?>

    <?php if (!empty($email)) { ?>
        <a href="mailto:<?php echo $email; ?>"
           class="contact-info-data d-block mb-3 animation" data-animation="slideUp" data-delay="0.4s">
            <?php echo $email; ?>
        </a>
    <?php 
     }
    ?>

</div>