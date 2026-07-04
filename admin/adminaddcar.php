<?php
$page_title = 'Add Vehicle';
require 'includes_header.php';

$db = new mysqli("localhost", "root", "root", "car_showroom");
$success = '';
$error   = '';

if (isset($_POST['add'])) {
    $cmodel = trim($_POST['model'] ?? '');
    $chasis = trim($_POST['chasis'] ?? '');
    $color  = trim($_POST['color'] ?? '');

    if (!$cmodel)              $error = 'Please select a car model.';
    elseif (!ctype_digit($chasis)) $error = 'Chasis number must be numeric.';
    elseif (strlen($color) < 2)    $error = 'Please enter a valid colour.';

    if (!$error) {
        // Prepared statement — no SQL injection
        $stmt = $db->prepare("SELECT model FROM model WHERE name = ?");
        $stmt->bind_param("s", $cmodel);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$row) {
            $error = 'Model not found in database.';
        } else {
            $dbmodelno = $row['model'];
            $insert = $db->prepare("INSERT INTO car (chassis_number, model, color) VALUES (?, ?, ?)");
            $insert->bind_param("sss", $chasis, $dbmodelno, $color);
            if ($insert->execute()) {
                $success = "Car added to inventory successfully!";
            } else {
                $error = "Failed to add car. It may already exist.";
            }
            $insert->close();
        }
    }
}
?>

<div class="admin-card">
    <div class="admin-card-header">Add a Car to Inventory</div>
    <div class="admin-card-body">

        <?php if ($success): ?>
            <div class="napp-alert-ok"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="napp-alert-err"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post" action="adminaddcar.php" style="max-width:500px;margin:0 auto;">
            <div class="napp-form-group">
                <label>Select Car Model</label>
                <select name="model" required>
                    <option value="">— Select car —</option>
                    <optgroup label="Toyota">
                        <option value="Toyota Land Cruiser Prado">Land Cruiser Prado</option>
                        <option value="Toyota Fortuner">Fortuner</option>
                        <option value="Toyota Camry">Camry</option>
                        <option value="Toyota Innova Crysta">Innova Crysta</option>
                        <option value="Toyota Etios Cross">Etios Cross</option>
                    </optgroup>
                    <optgroup label="Audi">
                        <option value="Audi R8">R8</option>
                        <option value="Audi Q7">Q7</option>
                        <option value="Audi RS7">RS7</option>
                        <option value="Audi A8">A8</option>
                        <option value="Audi TT">TT</option>
                    </optgroup>
                    <optgroup label="BMW">
                        <option value="BMW M4">M4</option>
                        <option value="BMW X6">X6</option>
                        <option value="BMW i8">i8</option>
                        <option value="BMW M3">M3</option>
                        <option value="BMW X3">X3</option>
                    </optgroup>
                    <optgroup label="Chevrolet">
                        <option value="Chevrolet Trailblazer">Trailblazer</option>
                        <option value="Chevrolet Cruze">Cruze</option>
                        <option value="Chevrolet Sail">Sail</option>
                        <option value="Chevrolet Beat">Beat</option>
                    </optgroup>
                    <optgroup label="Aston Martin">
                        <option value="Aston Martin Db11">Db11</option>
                        <option value="Aston Martin Rapide">Rapide</option>
                        <option value="Aston Martin Vanquish">Vanquish</option>
                        <option value="Aston Martin Vantage">Vantage</option>
                        <option value="Aston Martin Vulcan">Vulcan</option>
                    </optgroup>
                    <optgroup label="Mitsubishi">
                        <option value="Mitsubishi Cedia">Cedia</option>
                        <option value="Mitsubishi Lancer">Lancer</option>
                        <option value="Mitsubishi Montero">Montero</option>
                        <option value="Mitsubishi Outlander">Outlander</option>
                        <option value="Mitsubishi Pajero">Pajero</option>
                    </optgroup>
                </select>
            </div>

            <div class="napp-form-group">
                <label>Chasis Number</label>
                <input type="text" name="chasis" placeholder="e.g. 1234567890" required pattern="\d+">
            </div>

            <div class="napp-form-group">
                <label>Colour</label>
                <input type="text" name="color" placeholder="e.g. Midnight Black" required>
            </div>

            <button type="submit" name="add" value="add" class="napp-btn">Add Car to Inventory</button>
        </form>

    </div>
</div>

<?php require 'includes_footer.php'; ?>
