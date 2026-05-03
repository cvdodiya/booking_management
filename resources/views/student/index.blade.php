<html>
    <head>
        <title>Student Management</title>
    </head>
    <body>
        <table align="center" cellspacing="10" cellpadding="10">
            <tr>
                <th colspan="2">Title : {{ $family['parent_name'] }}</th>
            </tr>
            @foreach($students as  $student)
                <tr>
                    <td><b>{{ $student['name'].' '.$student['status'] }}</b></td>
                </tr>
                @if($student['status'] != 'paid')
                    <?php
                    //array_multisort(array_column($student['fees'],'label'),SORT_ASC,$student['fees']);
                    ?>
                    @foreach($student['fees'] as $index => $fee)
                        @if($fee['status'] != 'paid')
                        @php
                            if(str_contains($fee['label'],'EMI')){
                                $type = "EMI";
                            } else if(str_contains($fee['label'],'Tuition')){
                                $type = "Tuition";
                            } else if(str_contains($fee['label'],'Picnic')){
                                $type = "Picnic";
                            } else if(str_contains($fee['label'],'Transport')){
                                $type = "Transport";
                            }
                        @endphp
                        <tr>
                            <td>
                                <input type="checkbox" name="fees_{{ $type.'_'.$student['id'] }}[]" 
                                class="cls_fees" value="{{ $fee['payable_amount'] }}"
                                data-amount="{{ $fee['payable_amount'] }}"
                                data-student-name="{{ $student['name'] }}"
                                data-index="{{ $index }}" 
                                data-id="{{ $student['id'] }}" data-type="{{ $type }}">
                                {{ $fee['label'].' '.$fee['status'].' '.$fee['payable_amount'] }}
                            </td>
                        </tr>
                        @endif
                    @endforeach
                @endif
            @endforeach    
            <tr>
                <th>Total : <span class="total_fees"></span></th>
            </tr>
            <tr>
                <th colspan="2"><button type="button" class="reviewBtn">Review</th>
            </tr>
        </table>
       
    </body>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" ></script>
    <script>
        $(document).ready(function(){
            $(document).on('change', '.cls_fees', function() {
                var type = $(this).data('type');
                var studentId = $(this).data('id');

                // function sepration for logic
                if (type === 'EMI' || type === 'Tuition' || type === 'Picnic') {
                    sequentialLogic($(this), studentId);
                }
                
                // once checkbox done make total checked wise logic
                updateTotal();
            });

            function sequentialLogic(current, studentId) {
                
                let currentType = current.data('type');
                let currentIndex = current.data('index');
                let isChecked    = current.is(':checked');
                
                // check all related data with name
                let selector = 'input[name="fees_' + currentType + '_' + studentId + '[]"]';
                let all = $(selector);

                all.each(function () {
                    let index = $(this).data('index');

                    if (isChecked) {
                        // ✅ select all previous
                        if (index <= currentIndex) {
                            $(this).prop('checked', true);
                        }
                    } else {
                        // ❌ uncheck all next
                        if (index >= currentIndex) {
                            $(this).prop('checked', false);
                        }
                    }

                });
            }

            function updateTotal() {
                let total = 0;

                $('.cls_fees:checked').each(function () {
                    if (!$(this).prop('disabled')) {
                        total += Number($(this).data('amount'));
                    }
                });
                

                $('.total_fees').text(total);
            }

            $(document).on('click','.reviewBtn',function(){
                let result = {};
                let total = 0;
                let html = '';

                $('.cls_fees:checked').each(function () {

                    let studentId = $(this).data('id');
                    let studentName = $(this).data('student-name');
                    let type = $(this).data('type');
                    let amount = $(this).data('amount');

                    if(!result[studentId]) {
                        result[studentId] = {
                            name :studentName,
                            items : []
                        };
                    }

                    result[studentId].items.push({
                        label : type,
                        amount : amount
                    });

                    total += amount;
                });    

                // alert printing logic 
                $.each(result, function(studentId,studentData){
                    html +=  studentData.name + "\n";

                    studentData.items.forEach(function (item){
                        html +=  item.label + '  INR '+item.amount+'\n';
                    });
                    
                });
                html += 'Total :' + total;
                alert(html);
            });
            
        });
    </script>

</html>