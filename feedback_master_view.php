<?php include("aheader.php"); ?>

<section class="page-banner">
   <div class="container">
      <div class="page-breadcrumb"><a href="admin_home.php">Dashboard</a> / Feedback</div>
      <h1>Customer Feedback</h1>
      <p>Review feedback submitted by registered customers.</p>
   </div>
</section>

<section class="section-block pt-0">
   <div class="container">
      <div class="table-card">
         <div class="table-card-header">
            <h3>Feedback Entries</h3>
            <a href="admin_home.php" class="btn-dairy-outline btn-sm">Back to Dashboard</a>
         </div>
         <div class="table-responsive">
            <table class="table dairy-table">
               <thead>
                  <tr>
                     <th>Feedback ID</th>
                     <th>Feedback Message</th>
                     <th>User Name</th>
                     <th>Feedback Date</th>
                  </tr>
               </thead>
               <tbody>
                  <?php
                     $q = "SELECT f.feedback_id, f.feedback_message, f.feedback_date, u.user_name
                           FROM feedback_master f
                           LEFT JOIN user_master u ON f.user_id = u.user_id
                           ORDER BY f.feedback_id DESC";
                     $res = mysqli_query($cn, $q);
                     if (!$res) {
                         echo "<tr><td colspan='4' class='text-danger'>Error fetching feedback.</td></tr>";
                     } else {
                         $hasRows = false;
                         while ($row = mysqli_fetch_assoc($res)) {
                             $hasRows = true;
                             $userNameHtml = $row['user_name'] ? e($row['user_name']) : "<span class='text-muted font-italic'>User not found</span>";
                             echo "<tr>
                                <td>" . (int)$row['feedback_id'] . "</td>
                                <td>" . e($row['feedback_message']) . "</td>
                                <td><strong>" . $userNameHtml . "</strong></td>
                                <td style='white-space:nowrap;'>" . e($row['feedback_date']) . "</td>
                             </tr>";
                         }
                         if (!$hasRows) {
                             echo "<tr><td colspan='4' class='text-center text-muted py-4'>No feedback entries found.</td></tr>";
                         }
                     }
                  ?>
               </tbody>
            </table>
         </div>
      </div>
   </div>
</section>

<?php include("footer.php"); ?>
