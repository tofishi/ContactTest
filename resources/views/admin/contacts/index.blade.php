@extends('admin.layout.app')

@section('content')
<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="page-title">Contacts / Generate Report</h4>
    <p class="page-subtitle">Manage contacts, upload files & dynamic fields.</p>

    <!-- FILTER CARD -->
    <div class="card mb-4">
      <div class="card-body">
        <div class="row g-3 align-items-end">

          <div class="col-md-3">
            <label class="form-label">Name</label>
            <input id="filter_name" class="form-control" placeholder="Search name">
          </div>

          <div class="col-md-3">
            <label class="form-label">Email</label>
            <input id="filter_email" class="form-control" placeholder="Search email">
          </div>

          <div class="col-md-2">
            <label class="form-label">Gender</label>
            <select id="filter_gender" class="form-select">
              <option value="">All</option>
              <option value="male">Male</option>
              <option value="female">Female</option>
              <option value="other">Other</option>
            </select>
          </div>

          <div class="col-md-4 text-end">
            <button id="btn-filter" class="btn btn-outline-primary me-2">Filter</button>
            <button id="btn-reset" class="btn btn-outline-secondary me-2">Reset</button>
            <button id="btn-new" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#contactModal">New Contact</button>
          </div>

        </div>
      </div>
    </div>

    <!-- CONTACT TABLE -->
    <div class="card mb-4">
      <div class="card-body">
        <div id="messages"></div>

        <div class="table-responsive">
          <table class="table table-striped" id="contacts-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Profile</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Gender</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="contacts-body"></tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- CREATE/EDIT MODAL -->
    <div class="modal fade" id="contactModal" tabindex="-1">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <form id="contactForm" class="modal-content" enctype="multipart/form-data">

          @csrf
          <input type="hidden" id="contact_id" name="contact_id">

          <div class="modal-header">
            <h5 class="modal-title" id="modalTitle">New Contact</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <div class="modal-body">

            <div id="form-messages"></div>

            <div class="row g-3">

              <div class="col-md-6">
                <label class="form-label">Name *</label>
                <input type="text" name="name" id="name" class="form-control" required>
              </div>

              <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control">
              </div>

              <div class="col-md-6">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" id="phone" class="form-control">
              </div>

              <div class="col-md-6">
                <label class="form-label">Gender</label>
                <div class="d-flex gap-3">
                  <label><input type="radio" name="gender" value="male"> Male</label>
                  <label><input type="radio" name="gender" value="female"> Female</label>
                  <label><input type="radio" name="gender" value="other"> Other</label>
                </div>
              </div>

              <div class="col-md-6">
                <label class="form-label">Profile Image</label>
                <input type="file" name="profile_image" id="profile_image" class="form-control" accept="image/*">
                <div id="profile_preview" class="mt-2"></div>
              </div>

              <div class="col-md-6">
                <label class="form-label">Additional File</label>
                <input type="file" name="additional_file" class="form-control" accept=".pdf,.doc,.docx,.txt,.csv">
              </div>

               

              <!-- CUSTOM FIELDS -->
              <div class="col-12">
                <label class="form-label">Custom Fields</label>

                <div id="custom-fields-wrapper" class="mb-2"></div>

                <button type="button" id="add-custom-field"
                        class="btn btn-sm btn-outline-secondary">+ Add Custom Field</button>
              </div>

            </div>
          </div>

          <div class="modal-footer">
            <button type="reset" class="btn btn-secondary" id="form-reset">Reset</button>
            <button type="submit" class="btn btn-primary" id="saveBtn">Save</button>
          </div>

        </form>
      </div>
    </div>

  </div>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script>
  $(function(){

    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    // RESET FORM
    function resetForm(){
        $('#contactForm')[0].reset();
        $('#contact_id').val('');
        $('#profile_preview').html('');
        $('#custom-fields-wrapper').html('');
        $('#form-messages').html('');
    }

    // NEW CONTACT
    $('#btn-new').click(function(){
        resetForm();
        $('#modalTitle').text('New Contact');
    });

    // ADD CUSTOM FIELD
    function addCustomFieldRow(key='', label='', value=''){
      
        const id = Date.now();
        let row = `
            <div class="d-flex gap-2 mb-2 custom-row">
                <input class="form-control form-control-sm custom-key" placeholder="Key" value="${key}">
                <input class="form-control form-control-sm custom-label" placeholder="Label" value="${label}">
                <input class="form-control form-control-sm custom-value" placeholder="Value" value="${value}">
                <button class="btn btn-sm btn-danger remove-custom" type="button">X</button>
            </div>`;
        $('#custom-fields-wrapper').append(row);
    }

    $('#add-custom-field').click(() => addCustomFieldRow());

    $(document).on('click','.remove-custom',function(){
        $(this).closest('.custom-row').remove();
    });

 
});
</script>
@endsection
