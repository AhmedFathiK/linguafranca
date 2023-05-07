$(function () {
    'use strict'
    $('#personal_information').steps({
        headerTag: 'h3',
        bodyTag: 'section',
        autoFocus: true,
        titleTemplate: '<span class="number">#index#<\/span> <span class="title">#title#<\/span>',
        onStepChanging: function (event, currentIndex, newIndex) {
            if (currentIndex < newIndex) {
                // Step 1 form validation
                if (currentIndex === 0) {
                    var fname = $('#firstname').parsley();
                    var lname = $('#lastname').parsley();
                    var phone1 = $('#phone1').parsley();
                    var phone2 = $('#phone2').parsley();
                    var courses = $('#courses').parsley();
                    var category = $('#category').parsley();
                    if (fname.isValid() && lname.isValid() && phone1.isValid() && phone2.isValid() && courses.isValid() && category.isValid()) {
                        return true;
                    } else {
                        fname.validate();
                        lname.validate();
                        phone1.validate();
                        phone2.validate();
                        courses.validate();
                        category.validate();
                    }
                }
                // Always allow step back to the previous step even if the current step is not valid.
            } else {
                return true;
            }
        },
        onFinished: function (event, currentIndex) {
            $("#form").submit();
        },
        /* Labels */
        labels: {
            cancel: "إلغاء",
            current: "الخطوة الحالية:",
            pagination: "تصفح",
            finish: "إنهاء",
            next: "التالي",
            previous: "السابق",
            loading: "جاري التحميل ..."
        }
    });

});
