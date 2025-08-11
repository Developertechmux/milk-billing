$(document).ready(function () {
  window._token = $('meta[name="csrf-token"]').attr('content')

  moment.updateLocale('en', {
    week: {dow: 1} // Monday is the first day of the week
  })

  $('.date').datetimepicker({
    format: 'MM/DD/YYYY',
    locale: 'en',
    icons: {
      up: 'fas fa-chevron-up',
      down: 'fas fa-chevron-down',
      previous: 'fas fa-chevron-left',
      next: 'fas fa-chevron-right'
    }
  })

  $('.datetime').datetimepicker({
    format: 'MM/DD/YYYY HH:mm:ss',
    locale: 'en',
    sideBySide: true,
    icons: {
      up: 'fas fa-chevron-up',
      down: 'fas fa-chevron-down',
      previous: 'fas fa-chevron-left',
      next: 'fas fa-chevron-right'
    }
  })

  $('.timepicker').datetimepicker({
    format: 'HH:mm:ss',
    icons: {
      up: 'fas fa-chevron-up',
      down: 'fas fa-chevron-down',
      previous: 'fas fa-chevron-left',
      next: 'fas fa-chevron-right'
    }
  })



  $('.treeview').each(function () {
    var shouldExpand = false
    $(this).find('li').each(function () {
      if ($(this).hasClass('active')) {
        shouldExpand = true
      }
    })
    if (shouldExpand) {
      $(this).addClass('active')
    }
  })

  $('.c-header-toggler.mfs-3.d-md-down-none').click(function (e) {
    $('#sidebar').toggleClass('c-sidebar-lg-show');

    setTimeout(function () {
      $($.fn.dataTable.tables(true)).DataTable().columns.adjust();
    }, 400);
  });

})
function convertPhpToJsDateFormat(phpFormat) {
    console.log(phpFormat)
    const formatMappings = {
        d: 'DD',
        D: 'ddd',
        j: 'd',
        l: 'dddd',
        S: 'o',
        w: 'e',
        F: 'MMMM',
        m: 'MM',
        M: 'MMM',
        n: 'M',
        Y: 'YYYY',
        y: 'yy',
        a: 'tt',
        A: 'TT',
        g: 'h',
        G: 'H',
        h: 'hh',
        H: 'HH',
        i: 'mm',
        s: 'ss',
        O: 'Z',
        P: 'Z',
        c: 's',
        r: 'r',
        U: 'U'
    };

    let jsFormat = '';

    for (let i = 0; i < phpFormat.length; i++) {
        const char = phpFormat[i];
        const nextChar = phpFormat[i + 1];

        if (char === '\\') {
            jsFormat += nextChar;
            i++;
        } else if (formatMappings[char]) {
            jsFormat += formatMappings[char];
        } else {
            jsFormat += char;
        }
    }
console.log(jsFormat);
    return jsFormat;
}
