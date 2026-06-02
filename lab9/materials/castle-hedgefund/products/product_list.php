<!DOCTYPE html>
<html lang="en">
    
<head>
        <title>Castle Hedgefund</title> 
        <link rel="stylesheet" href="styles/main.css">
        <link rel="stylesheet" href="styles/products.css">
</head>

<body>
    <?php include 'view/header.php'; ?>
    <?php include 'view/horizontal_nav_bar.php'; ?>
    <main>
        <?php if($product_name != null && $product_name != false): ?>
            <?php foreach($product_list as $product): ?>
            <?php if($product_name == $product): ?>
                <?php $product_name = $product_name.'.php'; ?>
                <?php break; ?>
            <?php endif; ?>
            <?php endforeach; ?>
        
        <?php include 'products/'.$product_name; ?>
        <?php else: ?>
        <section>
                <p>Enter a portfolio code (e.g. <strong>aggressive_growth</strong> to view portfolio detail)</p>
                <form action='../index.php' method='get'>
                    <input type='hidden' name='action' value='products'>
                    <input type='text' name='portfolio' placeholder=''>
                    <button type='submit'>View Analysis</button>
                </form>
        </section>
        <?php endif; ?>
       
    </main>
    <?php include 'view/footer.php'; ?>
    <script src="scripts\date.js"></script>
    
</body>

</html>
