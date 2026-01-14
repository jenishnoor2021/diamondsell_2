@extends('layouts.admin')

@section('content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
   <!-- Content Header (Page header) -->
   <section class="content-header" style="display: flex; align-items: center;">
      <h1>
         Add Diamond
      </h1>
      <ol class="breadcrumb">
         <li><a href="/admin/dashboard"><i class="fa fa-dashboard"></i> Home</a></li>
         <li class="active">Add Diamond</li>
      </ol>
   </section>
   <!-- Main content -->
   <section class="content">
      <div class="box box-info">
         <div class="box-body">

            {!! Form::open(['method'=>'POST', 'action'=> 'AdminDiamondController@store','files'=>true,'class'=>'form-horizontal','name'=>'adddiamondsform']) !!}
            @csrf
            <div class="row">
               <!-- right column -->
               <div class="col-md-6">
                  <!-- Horizontal Form -->

                  <div class="form-group">
                     <label for="parties_id" class="col-sm-2 control-label">Party<span class="text-danger">*</span></label>
                     <div class="col-sm-8">
                        <select name="parties_id" id="parties_id" class="form-control" style="width:100%" required>
                           <option value="">Select Party</option>
                           @foreach ($partys as $party)
                           <option value="{{$party->id}}" data-mobile="{{$party->mobile}}">{{$party->fname}}</option>
                           @endforeach
                        </select>
                        @if($errors->has('parties_id'))
                        <div class="error text-danger">{{ $errors->first('parties_id') }}</div>
                        @endif
                     </div>
                  </div>
                  <div class="form-group">
                     <label for="party_code" class="col-sm-2 control-label">Mobile<span class="text-danger">*</span></label>
                     <div class="col-sm-8">
                        <input type="number" name="mobile" class="form-control form-control-rounded" id="mobile" placeholder="Enter mobile" value="{{ old('mobile') }}" required>
                        @if($errors->has('mobile'))
                        <div class="error text-danger">{{ $errors->first('mobile') }}</div>
                        @endif
                     </div>
                  </div>
                  <div class="form-group">
                     <label for="dimond_name" class="col-sm-2 control-label">Stone Id<span class="text-danger">*</span></label>
                     <div class="col-sm-8">
                        <input type="text" class="form-control" name="dimond_name" id="dimond_name" placeholder="Enter dimond name" required>
                        @if($errors->has('dimond_name'))
                        <div class="error text-danger">{{ $errors->first('dimond_name') }}</div>
                        @endif
                     </div>
                  </div>
                  <div class="form-group">
                     <label for="weight" class="col-sm-2 control-label">Weight<span class="text-danger">*</span></label>
                     <div class="col-sm-8">
                        <input type="text" class="form-control" name="weight" id="weight" placeholder="Enter weight" required>
                        @if($errors->has('weight'))
                        <div class="error text-danger">{{ $errors->first('weight') }}</div>
                        @endif
                     </div>
                  </div>
                  <div class="form-group">
                     <label for="shape" class="col-sm-2 control-label">Shape</label>
                     <div class="col-sm-8">
                        <select name="shape" id="shape" class="form-control" style="width:100%">
                           <option value="RB">RB</option>
                           <option value="Oval">Oval</option>
                           <option value="Pear">Pear</option>
                           <option value="Princess">Princess</option>
                           <option value="Radiant">Radiant</option>
                           <option value="Heart">Heart</option>
                           <option value="EM">EM</option>
                           <option value="Cushion">Cushion</option>
                           <option value="Marcus">Marcus</option>
                           <option value="Other">Other</option>
                        </select>
                        @if($errors->has('shape'))
                        <div class="error text-danger">{{ $errors->first('shape') }}</div>
                        @endif
                     </div>
                  </div>
                  <div class="form-group">
                     <label for="purity" class="col-sm-2 control-label">Purity</label>
                     <div class="col-sm-8">
                        <select name="purity" id="purity" class="form-control" style="width:100%">
                           <option value="IF">IF</option>
                           <option value="VVS1">VVS1</option>
                           <option value="VVS2">VVS2</option>
                           <option value="VS1">VS1</option>
                           <option value="VS2">VS2</option>
                           <option value="SI1">SI1</option>
                           <option value="SI2">SI2</option>
                           <option value="I1">I1</option>
                           <option value="I2">I2</option>
                        </select>
                        @if($errors->has('purity'))
                        <div class="error text-danger">{{ $errors->first('purity') }}</div>
                        @endif
                     </div>
                  </div>
                  <div class="form-group">
                     <label for="color" class="col-sm-2 control-label">Color</label>
                     <div class="col-sm-8">
                        <select name="color" id="color" class="form-control" style="width:100%">
                           <option value="D">D</option>
                           <option value="E">E</option>
                           <option value="F">F</option>
                           <option value="G">G</option>
                           <option value="H">H</option>
                           <option value="I">I</option>
                           <option value="J">J</option>
                           <option value="K">K</option>
                           <option value="L">L</option>
                           <option value="M">M</option>
                           <option value="N">N</option>
                        </select>
                        @if($errors->has('color'))
                        <div class="error text-danger">{{ $errors->first('color') }}</div>
                        @endif
                     </div>
                  </div>
                  <div class="form-group">
                     <label for="cut" class="col-sm-2 control-label">Cut</label>
                     <div class="col-sm-8">
                        <select name="cut" id="cut" class="form-control" style="width:100%" required>
                           <option value="EX">EX</option>
                           <option value="Ideal">Ideal</option>
                           <option value="VG">VG</option>
                           <option value="GD">GD</option>
                        </select>
                        @if($errors->has('cut'))
                        <div class="error text-danger">{{ $errors->first('cut') }}</div>
                        @endif
                     </div>
                  </div>
                  <div class="form-group">
                     <label for="polish" class="col-sm-2 control-label">Polish</label>
                     <div class="col-sm-8">
                        <select name="polish" id="polish" class="form-control" style="width:100%" required>
                           <option value="EX">EX</option>
                           <option value="Ideal">Ideal</option>
                           <option value="VG">VG</option>
                           <option value="GD">GD</option>
                        </select>
                        @if($errors->has('polish'))
                        <div class="error text-danger">{{ $errors->first('polish') }}</div>
                        @endif
                     </div>
                  </div>
                  <div class="form-group">
                     <label for="symmetry" class="col-sm-2 control-label">Symmetry</label>
                     <div class="col-sm-8">
                        <select name="symmetry" id="symmetry" class="form-control" style="width:100%" required>
                           <option value="EX">EX</option>
                           <option value="Ideal">Ideal</option>
                           <option value="VG">VG</option>
                           <option value="GD">GD</option>
                        </select>
                        @if($errors->has('symmetry'))
                        <div class="error text-danger">{{ $errors->first('symmetry') }}</div>
                        @endif
                     </div>
                  </div>
                  <div class="form-group">
                     <label for="fn" class="col-sm-2 control-label">FN</label>
                     <div class="col-sm-8">
                        <select name="fn" id="fn" class="form-control" style="width:100%" required>
                           <option value="none">None</option>
                           <option value="faint">Faint</option>
                           <option value="medium">Medium</option>
                           <option value="strong">Strong</option>
                        </select>
                        @if($errors->has('fn'))
                        <div class="error text-danger">{{ $errors->first('fn') }}</div>
                        @endif
                     </div>
                  </div>
                  <div class="form-group">
                     <label for="lb" class="col-sm-2 control-label">LB</label>
                     <div class="col-sm-8">
                        <select name="lb" id="lb" class="form-control" style="width:100%" required>
                           <option value="GIA">GIA</option>
                           <option value="IGI">IGI</option>
                           <option value="HRD">HRD</option>
                        </select>
                        @if($errors->has('lb'))
                        <div class="error text-danger">{{ $errors->first('lb') }}</div>
                        @endif
                     </div>
                  </div>
               </div>
               <!--/.col (right) -->

               <!-- left column -->
               <div class="col-md-6">
                  <!-- Horizontal Form -->
                  <div class="form-group">
                     <label for="rep_name" class="col-sm-4 control-label">Broker Name<span class="text-danger">*</span></label>
                     <div class="col-sm-6">
                        <input type="text" class="form-control" name="rep_name" id="rep_name" placeholder="Enter rep name" required>
                        @if($errors->has('rep_name'))
                        <div class="error text-danger">{{ $errors->first('rep_name') }}</div>
                        @endif
                     </div>
                  </div>
                  <div class="form-group">
                     <label for="amount" class="col-sm-4 control-label">Sell Amount ($)<span class="text-danger">*</span></label>
                     <div class="col-sm-6">
                        <input type="text" class="form-control" name="amount" id="amount" placeholder="Enter amount" required>
                        @if($errors->has('amount'))
                        <div class="error text-danger">{{ $errors->first('amount') }}</div>
                        @endif
                     </div>
                  </div>
                  <div class="form-group">
                     <label for="discount" class="col-sm-4 control-label">Discount (%)<span class="text-danger">*</span></label>
                     <div class="col-sm-6">
                        <input type="text" class="form-control" name="discount" id="discount" placeholder="Enter discount (%)" required>
                        @if($errors->has('discount'))
                        <div class="error text-danger">{{ $errors->first('discount') }}</div>
                        @endif
                     </div>
                  </div>
                  <div class="form-group">
                     <label for="discount_amount" class="col-sm-4 control-label">Discount Amount ($)<span class="text-danger">*</span></label>
                     <div class="col-sm-6">
                        <input type="text" class="form-control" name="discount_amount" id="discount_amount" placeholder="Discount Amount" readonly>
                        @if($errors->has('discount_amount'))
                        <div class="error text-danger">{{ $errors->first('discount_amount') }}</div>
                        @endif
                     </div>
                  </div>
                  <div class="form-group">
                     <label for="total_amount" class="col-sm-4 control-label">Total Amount ($)<span class="text-danger">*</span></label>
                     <div class="col-sm-6">
                        <input type="text" class="form-control" name="total_amount" id="total_amount" placeholder="Discount Amount X Weight" readonly>
                        @if($errors->has('total_amount'))
                        <div class="error text-danger">{{ $errors->first('total_amount') }}</div>
                        @endif
                     </div>
                  </div>
                  <div class="form-group">
                     <label for="doller_rate" class="col-sm-4 control-label">Today Doller Rate<span class="text-danger">*</span></label>
                     <div class="col-sm-6">
                        <input type="text" class="form-control" name="doller_rate" id="doller_rate" placeholder="Doller Rate" required>
                        @if($errors->has('doller_rate'))
                        <div class="error text-danger">{{ $errors->first('doller_rate') }}</div>
                        @endif
                     </div>
                  </div>
                  <div class="form-group">
                     <label for="final_amount" class="col-sm-4 control-label">Final Amount (INR)<span class="text-danger">*</span></label>
                     <div class="col-sm-6">
                        <input type="text" class="form-control" name="final_amount" id="final_amount" placeholder="Total Amount X Doller Rate" readonly>
                        @if($errors->has('final_amount'))
                        <div class="error text-danger">{{ $errors->first('final_amount') }}</div>
                        @endif
                     </div>
                  </div>

                  <div class="form-group">
                     <label for="planes_id" class="col-sm-4 control-label">Plane<span class="text-danger">*</span></label>
                     <div class="col-sm-6">
                        <select name="planes_id" id="planes_id" class="form-control" style="width:100%" required>
                           <option value="">Select Plane</option>
                           @foreach ($planes as $plane)
                           <option value="{{$plane->id}}" data-created="{{ date('Y-m-d') }}" data-days="{{$plane->days}}">{{$plane->pname}}</option>
                           @endforeach
                        </select>
                        @if($errors->has('planes_id'))
                        <div class="error text-danger">{{ $errors->first('planes_id') }}</div>
                        @endif
                     </div>
                  </div>
                  <div class="form-group">
                     <label for="due_date" class="col-sm-4 control-label">Due date<span class="text-danger">*</span></label>
                     <div class="col-sm-6">
                        <input type="date" class="form-control" name="due_date" id="due_date" placeholder="Enter due date">
                        @if($errors->has('due_date'))
                        <div class="error text-danger">{{ $errors->first('due_date') }}</div>
                        @endif
                     </div>
                  </div>
                  <div class="form-group">
                     <label for="description" class="col-sm-4 control-label">Description</label>
                     <div class="col-sm-6">
                        <textarea type="text" name="description" class="form-control form-control-rounded" id="description" placeholder="Enter description">{{ old('description') }}</textarea>
                        @if($errors->has('description'))
                        <div class="error text-danger">{{ $errors->first('description') }}</div>
                        @endif
                     </div>
                  </div>

               </div>
               <!--/.col (left) -->
            </div>

            <div class="row">
               <div class="col-md-6 control-label">
                  {!! Form::submit('Add', ['class'=>'btn btn-success text-white mt-1','style'=>'width:150px']) !!}
               </div>
            </div>
            <!-- /.row -->
            {!! Form::close() !!}

         </div>
      </div>

   </section>
   <!-- /.content -->
</div>
@endsection

@section('script')
<script
   script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js">
</script>
<script>
   $(function() {
      $("form[name='adddiamondsform']").validate({
         rules: {
            parties_id: {
               required: true,
            },
            mobile: {
               required: true,
            },
            dimond_name: {
               required: true,
            },
            amount: {
               required: true,
            },
            planes_id: {
               required: true,
            },
            due_date: {
               required: true,
            },
         },
         submitHandler: function(form) {
            form.submit();
         }
      });
   });

   document.getElementById('parties_id').addEventListener('change', function() {
      // Get the selected option
      var selectedOption = this.options[this.selectedIndex];

      // Get the data-mobile attribute value
      var mobileNumber = selectedOption.getAttribute('data-mobile');

      // Set the value of the mobile input field
      document.getElementById('mobile').value = mobileNumber || '';
   });

   document.getElementById('planes_id').addEventListener('change', function() {
      // Get the selected option
      var selectedOption = this.options[this.selectedIndex];

      // Get the data-created and data-days attributes
      var createdDate = selectedOption.getAttribute('data-created');
      var daysToAdd = parseInt(selectedOption.getAttribute('data-days'), 10);

      if (createdDate && !isNaN(daysToAdd)) {
         // Parse the createdDate as a JavaScript Date object
         var date = new Date(createdDate);

         // Add the specified number of days
         date.setDate(date.getDate() + daysToAdd);

         // Format the new due date in 'YYYY-MM-DD' format
         var dueDate = date.toISOString().split('T')[0];

         // Set the value of the due_date input field
         document.getElementById('due_date').value = dueDate;
      }
   });

   document.addEventListener('DOMContentLoaded', function() {

      // 🔹 Common Function for Number Validation
      function allowOnlyDecimalInput(elementId) {
         const el = document.getElementById(elementId);
         if (!el) return;

         el.addEventListener('input', function(e) {
            // Remove any invalid characters except numbers and a single dot
            e.target.value = e.target.value.replace(/[^0-9.]/g, '');

            // Allow only one dot
            if ((e.target.value.match(/\./g) || []).length > 1) {
               e.target.value = e.target.value.substring(0, e.target.value.length - 1);
            }
         });
      }

      // 🔹 Apply this validation to multiple fields
      const fields = ['amount', 'discount', 'weight', 'doller_rate'];
      fields.forEach(field => allowOnlyDecimalInput(field));

   });
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
   $(document).ready(function() {

      function calculateValues() {
         let amount = parseFloat($('#amount').val()) || 0;
         let discount = parseFloat($('#discount').val()) || 0;
         let weight = parseFloat($('#weight').val()) || 0;
         let dollerRate = parseFloat($('#doller_rate').val()) || 0;

         // Discount Amount
         let discountAmount = (amount * discount) / 100;
         $('#discount_amount').val((amount - discountAmount).toFixed(2));

         // Total Amount
         let totalAmount = (amount - discountAmount) * weight;
         $('#total_amount').val(totalAmount.toFixed(2));

         // Final Amount
         let finalAmount = totalAmount * dollerRate;
         $('#final_amount').val(finalAmount.toFixed(2));
      }

      // Trigger calculation when any input changes
      $('#amount, #discount, #weight, #doller_rate').on('input', function() {
         calculateValues();
      });

   });
</script>
@endsection