<style>
  body {
    background: #f4f7fa;
  }

  .mainTitle {
    font-weight: 600;
    color: #1f2a36;
  }

  table.table-bordered {
    border: 1px solid #dee2e6;
    border-radius: 6px;
    background: #fff;
  }

  table th {
    background-color: #f0f3f7;
    color: #333;
    font-weight: 600;
  }

  table td {
    background: #fff;
    color: #444;
  }

  .over-title {
    font-size: 18px;
    color: #2b3e50;
  }

  .modal-content {
    border-radius: 10px;
  }

  .modal-header {
    background: #007bff;
    color: #fff;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
  }

  .modal-title {
    font-weight: 600;
  }

  .btn-primary {
    background: #007bff;
    border: none;
    transition: 0.3s;
  }

  .btn-primary:hover {
    background: #0056b3;
  }

  .table th,
  .table td {
    vertical-align: middle !important;
  }

  textarea.form-control {
    resize: vertical;
  }

  .btn-secondary {
    background-color: #6c757d;
    border: none;
  }

  .btn-secondary:hover {
    background-color: #545b62;
  }

  .modal-body table th {
    width: 40%;
  }

  .modal-body table td {
    width: 60%;
  }
</style>
<div class="modal-body">
  <form method="post" name="submit">
    <div class="form-group">
      <label>Blood Pressure:</label>
      <input name="bp" class="form-control" placeholder="Blood Pressure" required>
    </div>
    <div class="form-group">
      <label>Blood Sugar:</label>
      <input name="bs" class="form-control" placeholder="Blood Sugar" required>
    </div>
    <div class="form-group">
      <label>Weight:</label>
      <input name="weight" class="form-control" placeholder="Weight" required>
    </div>
    <div class="form-group">
      <label>Body Temperature:</label>
      <input name="temp" class="form-control" placeholder="Temperature" required>
    </div>
    <div class="form-group">
      <label>Prescription:</label>
      <textarea name="pres" class="form-control" rows="4" placeholder="Medical Prescription" required></textarea>
    </div>
  </form>
</div>
