<?php

require "db.php";
require "element-calculations.php";

$sql = "SELECT * FROM elements ORDER BY atomic_number ASC";
$result = $connection->query($sql);
$elements = [];


if ($result) {

    while ($row = $result->fetch_assoc()) {
        $elements[] = $row;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Periodic Table</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <div class="container-fluid px-2 mt-3">

        <div class="mx-auto" style="max-width: 1500px;">

            <h1 class="text-center mb-4">
                Periodic Table of Elements
            </h1>

            <!-- Main periodic table -->
            <div class="table-responsive">

                <table class="table table-bordered text-center align-middle periodic-table">

                    <thead>
                        <tr>
                            <th>Period / Group</th>

                            <?php for ($group = 1; $group <= 18; $group++): ?>
                                <th><?php echo htmlspecialchars((string)$group); ?></th>
                            <?php endfor; ?>

                        </tr>
                    </thead>

                    <tbody>

                        <!-- From periods 1 to 7 -->
                        <?php for ($period = 1; $period <= 7; $period++): ?>

                            <tr>
                                <th><?php echo htmlspecialchars((string)$period); ?></th>

                                <?php for ($group = 1; $group <= 18; $group++): ?>

                                    <td>
                                        <?php
                                        $found = false;

                                        foreach ($elements as $element):

                                            if (
                                                $element["period_number"] == $period &&
                                                $element["group_number"] == $group &&

                                                !(
                                                    ($element["atomic_number"] >= 58 && $element["atomic_number"] <= 71) ||
                                                    ($element["atomic_number"] >= 90 && $element["atomic_number"] <= 103)
                                                )
                                            ):
                                        ?>

                                                <button
                                                    type="button"
                                                    class="btn btn-outline-primary element-btn"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#elementModal<?php echo $element['atomic_number']; ?>">

                                                    <div class="fw-bold">
                                                        <?php echo htmlspecialchars((string)$element["atomic_number"]); ?>
                                                    </div>

                                                    <div class="fw-bold fs-5">
                                                        <?php echo htmlspecialchars($element["symbol"]); ?>
                                                    </div>

                                                    <small class="element-name">
                                                        <?php echo htmlspecialchars($element["name"]); ?>
                                                    </small>

                                                </button>

                                        <?php
                                                $found = true;
                                            endif;

                                        endforeach;

                                        if (!$found):
                                            echo "&nbsp;";
                                        endif;
                                        ?>
                                    </td>

                                <?php endfor; ?>

                            </tr>

                        <?php endfor; ?>

                        <!-- Lanthanides -->
                        <tr>
                            <th>Lanthanides</th>

                            <td colspan="2"></td>

                            <?php foreach ($elements as $element): ?>

                                <?php
                                if (
                                    $element["atomic_number"] >= 58 &&
                                    $element["atomic_number"] <= 71
                                ):
                                ?>

                                    <td>
                                        <button
                                            type="button"
                                            class="btn btn-outline-primary element-btn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#elementModal<?php echo $element['atomic_number']; ?>">

                                            <div class="fw-bold">
                                                <?php echo htmlspecialchars((string)$element["atomic_number"]); ?>
                                            </div>

                                            <div class="fw-bold fs-5">
                                                <?php echo htmlspecialchars($element["symbol"]); ?>
                                            </div>

                                            <small class="element-name">
                                                <?php echo htmlspecialchars($element["name"]); ?>
                                            </small>

                                        </button>
                                    </td>

                                <?php endif; ?>

                            <?php endforeach; ?>

                            <td colspan="2"></td>
                        </tr>

                        <!-- Actinides -->
                        <tr>
                            <th>Actinides</th>

                            <td colspan="2"></td>

                            <?php foreach ($elements as $element): ?>

                                <?php
                                if (
                                    $element["atomic_number"] >= 90 &&
                                    $element["atomic_number"] <= 103
                                ):
                                ?>

                                    <td>
                                        <button
                                            type="button"
                                            class="btn btn-outline-primary element-btn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#elementModal<?php echo $element['atomic_number']; ?>">

                                            <div class="fw-bold">
                                                <?php echo htmlspecialchars((string)$element["atomic_number"]); ?>
                                            </div>

                                            <div class="fw-bold fs-5">
                                                <?php echo htmlspecialchars($element["symbol"]); ?>
                                            </div>

                                            <small class="element-name">
                                                <?php echo htmlspecialchars($element["name"]); ?>
                                            </small>

                                        </button>
                                    </td>

                                <?php endif; ?>

                            <?php endforeach; ?>

                            <td colspan="2"></td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- Element detail modals -->
    <?php foreach ($elements as $element): ?>
        <?php
        //element-calculation logic
        $properties = calculateElementProperties($element);
        ?>

        <div
            class="modal fade"
            id="elementModal<?php echo htmlspecialchars((string)$element['atomic_number']); ?>"
            tabindex="-1"
            aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered">

                <div class="modal-content">

                    <div class="modal-header">

                        <h5 class="modal-title">
                            <?php echo htmlspecialchars($element["name"]); ?>
                        </h5>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close">
                        </button>

                    </div>

                    <div class="modal-body">

                        <h2 class="text-center mb-3">
                            <?php echo htmlspecialchars($element["symbol"]); ?>
                        </h2>

                        <p>
                            <span class="fw-bold">Atomic Number:</span>
                            <?php echo htmlspecialchars((string)$element["atomic_number"]); ?>
                        </p>

                        <p>
                            <span class="fw-bold">Atomic Mass:</span>
                            <?php echo htmlspecialchars((string)($element["atomic_mass"] ?? "")); ?>
                        </p>

                        <p>
                            <span class="fw-bold">Category:</span>
                            <?php echo htmlspecialchars($element["category"] ?? ""); ?>
                        </p>

                        <p>
                            <span class="fw-bold">Period:</span>
                            <?php echo htmlspecialchars((string)($element["period_number"] ?? "")); ?>
                        </p>

                        <p>
                            <span class="fw-bold">Group:</span>
                            <?php echo htmlspecialchars((string)($element["group_number"] ?? "")); ?>
                        </p>
                        <!-- Calculated props-->
                        <hr>

                        <h5 class="mb-3">Calculated Properties</h5>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">

                                <tbody>

                                    <tr>
                                        <th>Number of Protons</th>
                                        <td>
                                            <?php echo $properties['protons']; ?>
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Number of Electrons</th>
                                        <td>
                                            <?php echo $properties['electrons']; ?>
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Number of Neutrons</th>
                                        <td>
                                            <?php echo $properties['neutrons']; ?>
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Occupied Electron Shells</th>
                                        <td>
                                            <?php echo $properties['shells']; ?>
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Valence Electrons</th>
                                        <td>
                                            <?php
                                            echo $properties['valence_electrons'] !== null
                                                ? $properties['valence_electrons']
                                                : 'Not calculated';
                                            ?>
                                        </td>
                                    </tr>

                                </tbody>

                            </table>
                        </div>

                    </div>

                    <div class="modal-footer">

                        <button
                            type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                            Close
                        </button>

                    </div>

                </div>

            </div>

        </div>

    <?php endforeach; ?>

    <!-- Bootstrap bundle for modal functionality -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>