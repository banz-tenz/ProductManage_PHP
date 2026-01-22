<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Promotion</title>
  <link rel="stylesheet" href="../assets/css/createPromotion.css">
</head>
<body>

  <div class="container">
    <h2>Edit Promotion</h2>

    <form action="../index.php?page=promotions&action=update" method="POST">
      <input type="hidden" name="promotionId" value="<?= $promotion['promotionId'] ?>">
      
      <div class="form-group">
        <label for="promotionName">Promotion Name</label>
        <input type="text" id="promotionName" name="promotionName" value="<?= htmlspecialchars($promotion['promotionName']) ?>" required>
      </div>

      <div class="date-row">
        <div class="form-group">
          <label for="startDate">Start Date</label>
          <input type="date" id="startDate" name="startDate" value="<?= htmlspecialchars($promotion['startDate']) ?>" required>
        </div>

        <div class="form-group">
          <label for="endDate">End Date</label>
          <input type="date" id="endDate" name="endDate" value="<?= htmlspecialchars($promotion['endDate']) ?>" required>
        </div>
      </div>

      <div class="btn-group">
        <button type="submit" class="btn">Update Promotion</button>
        <a href="../index.php?page=promotions">Cancel</a>
      </div>
    </form>
  </div>

</body>
</html>
