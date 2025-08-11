const header = `
<tr style="background:silver;">
<td class="title" style="padding:1px 10px;text-align:left; width:14%;line-height: 10px">Items Code<br> رمز الصنف </td>
<td class="title" style="text-align:center;line-height: 10px">Qty <br>كمية</td>
<td class="title" width="12.28%" style="text-align:center;line-height: 10px">U.Price<br> سعر الوحدة</td>
<td class="title" width="12.28%" style="text-align:center;line-height: 10px">Taxable Amount<br> المبلغ الخاضع للضريبة  </td>
<td class="title" width="12.28%" style="text-align:center;line-height: 10px">Discount<br> االخصومات  </td>
<td class="title" width="12.28%" style="text-align:center;line-height: 10px">After Discount<br> ابعد الخصم </td>
<td class="title" width="12.28%" style="text-align:center;line-height: 10px">VAT Amount<br>مبلغ الضريبة </td>
<td class="title" width="12.28%" style="text-align:center;line-height: 10px">Total with VAT <br> المجموع شامل الضريبة</td>
<td class="title" width="12.28%" style="text-align:center;line-height: 10px"> VAT<br> الضريبة </td>
</tr>
`
const emptyRow = `


<tr>
    <td class="noBorder" style="color:white;border:0;border-top: 0px !important;border-right: 0px;border-bottom: 0px;border-style:solid;border-color: #fff !important;padding-left:10px;line-height: 10px">.</td>
    <td class="noBorder" style="color:white;border:0;border-top: 0px !important;border-right: 0px;border-bottom: 0px;border-style:solid;border-color: #fff !important;padding-left:10px;line-height: 10px">.</td>
    <td class="noBorder" style="color:white;border:0;border-top: 0px !important;border-right: 0px;border-bottom: 0px;border-style:solid;border-color: #fff !important;padding-left:10px;line-height: 10px">.</td>
    <td class="noBorder" style="color:white;border:0;border-top: 0px !important;border-right: 0px;border-bottom: 0px;border-style:solid;border-color: #fff !important;padding-left:10px;line-height: 10px">.</td>
    <td class="noBorder" style="color:white;border:0;border-top: 0px !important;border-right: 0px;border-bottom: 0px;border-style:solid;border-color: #fff !important;padding-left:10px;line-height: 10px">.</td>
    <td class="noBorder" style="color:white;border:0;border-top: 0px !important;border-right: 0px;border-bottom: 0px;border-style:solid;border-color: #fff !important;padding-left:10px;line-height: 10px">.</td>
    <td class="noBorder" style="color:white;border:0;border-top: 0px !important;border-right: 0px;border-bottom: 0px;border-style:solid;border-color: #fff !important;padding-left:10px;line-height: 10px">.</td>
    <td class="noBorder" style="color:white;border:0;border-top: 0px !important;border-right: 0px;border-bottom: 0px;border-style:solid;border-color: #fff !important;padding-left:10px;line-height: 10px">.</td>
    <td class="noBorder" style="color:white;border:0;border-top: 0px !important;border-right: 0px;border-bottom: 0px;border-style:solid;border-color: #fff !important;padding-left:10px;line-height: 10px">.</td>
</tr>

<tr>
    <td class="desc" style="text-align:center;line-height: 10px;" colspan="8">
    <p _msttexthash="28687139" _msthash="39" style="color:white;"> . </p>
    </td>
</tr>


`

const paymentHeader = `
<tr style="border:0;border-bottom:1px;border-style:solid; border-color:#000; text-align:center;">
<td style="width:25%; padding-left:5px; font-size:10px;">Date</td>
<td style="width:25%; font-size:10px;">Type</td>
<td style="width:25%; font-size:10px" ;> Paid</td>
<td style="width:25%; font-size:10px" ;> Balance</td>
</tr>
`

const emptyPayment = `
<tr style="border:0; text-align:center;">
<td style="color:white;width:25%; padding-left:5px; font-size:10px;">-</td>
<td style="color:white;width:25%; font-size:10px;">-</td>
<td style="color:white;width:25%; font-size:10px" ;>-</td>
<td style="color:white;width:25%; font-size:10px" ;>-</td>
</tr>
`

const paymentFooter = `<tr   style="text-align:center;"> ${document.querySelector(".paymentFooter").innerHTML} </tr>`
console.log(paymentFooter)


function emptyProducts(html) {
    // first page
    table = html.querySelector('#products')
    var tbody = table.querySelector('tbody');
    if (!tbody) {
    tbody = document.createElement('tbody');
    table.appendChild(tbody);
    }
    tbody.innerHTML = header;
    productsAdded = 0
    index2 = 0
    while (index2 < 7*2) {
       tbody.innerHTML = tbody.innerHTML + emptyRow
       index2 = index2 + 2
    }

}

function emptyPayments(html) {
    table = document.querySelector('#payments')
    var tbody = table.querySelector('tbody');
    if (!tbody) {
    tbody = document.createElement('tbody');
    table.appendChild(tbody);
    }
    tbody.innerHTML = paymentHeader;
    paymentsAdded = 0
    while (paymentsAdded < 4) {
        tbody.innerHTML = tbody.innerHTML + emptyPayment
        paymentsAdded++
    }

}

function emptyTermsCond(html) {
    div = html.querySelector(".termsCondEng")
    divAr = html.querySelector(".termsCondAr")
    div.innerHTML, divAr.innerHTML = `
    <span>•</span>
    <span>•</span>
    <span>•</span>
    <span>•</span>
    <span>•</span>
    `

}
var pageNumber = 0

function updatePageNumber() {

    console.log('updatePageNumber')
    pageNumber = pageNumber + 1
    div = document.querySelectorAll("#pageNumberTd")
    console.log(div)
    for (var i = 0; i < div.length; i++) {
        div[i].innerHTML = `Page ${i+1} OF ${div.length}`
    }


}

function renderInvoice() {
    const maxProducts = 7
    const maxTerms = 5
    const maxPayment = 3

    pagesCount = 0
    pages = []

    // count products
    var productTable = document.querySelector("#products")
    var singleRowDivs = productTable.querySelectorAll('tr');
    singleProduct = singleRowDivs[1].innerHTML + singleRowDivs[1 + 1].innerHTML
    var productsArray = []

    i = 1
    while (i < singleRowDivs.length) {
        singleProduct = singleRowDivs[i].innerHTML
        productsArray.push(singleProduct.toString())
        i = i + 1
    };
    var productCount = productsArray.length/2;


    //count payments
    var paymentsTable = document.querySelector("#payments")
    var paymentRows = paymentsTable.querySelectorAll('tr');
    var paymentsArray = []



    console.log(paymentRows)
    i = 1
    paymentCount = 0
    while (i < paymentRows.length-1) {
        console.log(i)
        payment = paymentRows[i].innerHTML
        paymentsArray.push(payment.toString())
        i = i + 1
        paymentCount++
    };

    //term cond
    // count terms and conditions
    var termsConditionTable = document.querySelector(".termsCondEng");
    var termsConditionTableAr = document.querySelector(".termsCondAr");
    var termsCondRows = termsConditionTable.querySelectorAll("span");
    var termsCondRowsAr = termsConditionTableAr.querySelectorAll("span");
    var termsCondArrayEng = [];
    var termsCondArrayAr = [];

    console.log(termsCondRows);
    i = 0;
    termsCondCount = 0;
    while (i < termsCondRows.length - 1) {
        console.log(i);
        termCond = termsCondRows[i].innerHTML;
        termCondAr = termsCondRowsAr[i].innerHTML;
        termsCondArrayEng.push(termCond.toString());
        termsCondArrayAr.push(termCondAr.toString());
        i = i + 1;
        termsCondCount++;
    }
    console.log(termsCondArrayEng[1])




    //manage for products
    if (productCount > maxProducts) {

        // first page, limit products to 8
        table = document.getElementById('products')
        var tbody = table.querySelector('tbody');
        if (!tbody) {
        tbody = document.createElement('tbody');
        table.appendChild(tbody);
        }
        tbody.innerHTML = header;
        productsAdded = 0
        index = 0
        while (productsAdded < maxProducts) {
            rows = `<tr>` + productsArray[index] + `</tr>` + `<tr>` +  productsArray[index+1] + `</tr>`
            tbody.innerHTML = tbody.innerHTML + rows
            productsAdded++
            index = index + 2
        }


        iterations = Math.ceil(productCount / maxProducts)
        console.log("Iterations: " + iterations)

        for (var x = 2; x <= iterations; x++) {
            // Get the reference to the <html> element

            if (x == iterations) {
                var htmlElement = document.querySelector(".invoice");
                // Clone the <html> element and its descendants
                var clonedHtmlElement = htmlElement.cloneNode(true);
                var cloneProductTable = clonedHtmlElement.querySelector('#products')
                var tbody = cloneProductTable.querySelector('tbody');
                if (!tbody) {
                tbody = document.createElement('tbody');
                table.appendChild(tbody);
                }
                tbody.innerHTML = header;
                while (productsAdded < maxProducts*x && index < productsArray.length) {
                    rows = `<tr>` + productsArray[index] + `</tr>` + `<tr>` +  productsArray[index+1] + `</tr>`
                    tbody.innerHTML = tbody.innerHTML + rows
                    productsAdded++
                    index = index + 2
                }
                console.log("Products added: ", productsAdded)
                remainingProducts = (maxProducts*x) - productsAdded
                console.log(x,remainingProducts)

                if (remainingProducts < maxProducts) {
                    for (i = 0; i < remainingProducts; i++) {
                        tbody.innerHTML = tbody.innerHTML + emptyRow
                    }
                }

                div = clonedHtmlElement.querySelector(".termsCondEng")
                divAr = clonedHtmlElement.querySelector(".termsCondAr")
                div.innerHTML = `
                <span>• <br/> </span>
                <span>• <br/> </span>
                <span>• <br/> </span>
                <span>• <br/> </span>
                <span>• <br/> </span>
                `
                divAr.innerHTML = `
                <span>• <br/> </span>
                <span>• <br/> </span>
                <span>• <br/> </span>
                <span>• <br/> </span>
                <span>• <br/> </span>
                `
                table = clonedHtmlElement.querySelector('#payments')
                var tbody = table.querySelector('tbody');
                if (!tbody) {
                tbody = document.createElement('tbody');
                table.appendChild(tbody);
                }
                tbody.innerHTML = paymentHeader;
                paymentsAdded = 0
                while (paymentsAdded < 3) {
                    tbody.innerHTML = tbody.innerHTML + emptyPayment
                    paymentsAdded++
                }
                tbody.innerHTML = tbody.innerHTML + paymentFooter

                // Append the cloned HTML to the document body
                document.querySelector(".container").appendChild(clonedHtmlElement);
                updatePageNumber()
            } else {
                console.log(",")
                var htmlElement = document.querySelector(".invoice");
                // Clone the <html> element and its descendants
                var clonedHtmlElement = htmlElement.cloneNode(true);
                var cloneProductTable = clonedHtmlElement.querySelector('#products')
                var tbody = cloneProductTable.querySelector('tbody');
                if (!tbody) {
                tbody = document.createElement('tbody');
                table.appendChild(tbody);
                }
                tbody.innerHTML = header;
                while (productsAdded < maxProducts*x && index < productsArray.length) {
                    rows = `<tr>` + productsArray[index] + `</tr>` + `<tr>` +  productsArray[index+1] + `</tr>`
                    tbody.innerHTML = tbody.innerHTML + rows
                    productsAdded++
                    index = index + 2
                }
                div = clonedHtmlElement.querySelector(".termsCondEng")
                divAr = clonedHtmlElement.querySelector(".termsCondAr")
                div.innerHTML = `
                <span>• <br/> </span>
                <span>• <br/> </span>
                <span>• <br/> </span>
                <span>• <br/> </span>
                <span>• <br/> </span>
                `
                divAr.innerHTML = `
                <span>• <br/> </span>
                <span>• <br/> </span>
                <span>• <br/> </span>
                <span>• <br/> </span>
                <span>• <br/> </span>
                `
                emptyPayments(clonedHtmlElement)

                // Append the cloned HTML to the document body or invoice div
                document.querySelector(".container").appendChild(clonedHtmlElement);
                updatePageNumber()

            }


        }












    } else {

        // first page
        table = document.getElementById('products')
        var tbody = table.querySelector('tbody');
        if (!tbody) {
        tbody = document.createElement('tbody');
        table.appendChild(tbody);
        }
        tbody.innerHTML = header;
        productsAdded = 0
        index = 0
        while (productsAdded < maxProducts && index < productsArray.length) {
            rows = `<tr>` + productsArray[index] + `</tr>` + `<tr>` +  productsArray[index+1] + `</tr>`
            tbody.innerHTML = tbody.innerHTML + rows
            productsAdded++
            index = index + 2
        }

        console.log("Products added: " + productsAdded)
        remainingProducts = maxProducts - productsAdded
        console.log(x,remainingProducts)

        if (remainingProducts < maxProducts) {
            for (i = 0; i < remainingProducts; i++) {
                tbody.innerHTML = tbody.innerHTML + emptyRow
            }
        }
    }

    //manage for payments
    if (paymentCount > maxPayment) {

        // first page limit payments
        var htmlElement = document.querySelectorAll(".invoice")[0]
        table = document.getElementById('payments')
        var tbody = table.querySelector('tbody');
        if (!tbody) {
        tbody = document.createElement('tbody');
        table.appendChild(tbody);
        }
        tbody.innerHTML = paymentHeader;
        paymentsAdded = 0
        index = 0
        while (paymentsAdded < maxPayment) {
            rows = `<tr>` + paymentsArray[index] + `</tr>`
            tbody.innerHTML = tbody.innerHTML + rows
            paymentsAdded++
            index = index + 1
        }
        iterations = Math.ceil(paymentCount / maxPayment)
        console.log("Payment Iterations: " + iterations)
        tbody.innerHTML = tbody.innerHTML + paymentFooter


        for (var x = 2; x <= iterations; x++) {
            // Get the reference to the <html> element
            console.log("x ", x, "iterations: ", iterations  )
            if (x == iterations) {
                console.log("x=iterations")
                // check if second page exixts already

                var htmlElement = document.querySelectorAll(".invoice")
                if (htmlElement[x-1]) {
                    var clonedHtmlElement = htmlElement[x-1];
                } else {
                    var clonedHtmlElement = htmlElement[0].cloneNode(true);
                    emptyProducts(clonedHtmlElement)
                    updatePageNumber()

                }

                var clonePaymentTable = clonedHtmlElement.querySelector('#payments')
                var tbody = clonePaymentTable.querySelector('tbody');
                if (!tbody) {
                tbody = document.createElement('tbody');
                table.appendChild(tbody);
                }
                tbody.innerHTML = `
                <tr style="border:0;border-bottom:1px;border-style:solid; border-color:#000; text-align:left;">
                <td style="width:25%; padding-left:5px; font-size:10px;">Date</td>
                <td style="width:25%; font-size:10px;">Type</td>
                <td style="width:25%; font-size:10px" ;> Paid</td>
                <td style="width:25%; font-size:10px" ;> Balance</td>
                </tr>
                `
                tbody.innerHTML = paymentHeader;
                while (paymentsAdded < maxPayment*x && index < paymentsArray.length) {
                    rows = `<tr>` + paymentsArray[index] + `</tr>`
                    tbody.innerHTML = tbody.innerHTML + rows
                    paymentsAdded++
                    index = index + 1
                }
                remainingPayments = (maxPayment*x) - paymentsAdded

                if (remainingPayments <= maxPayment) {
                    for (i = 0; i < remainingPayments; i++) {
                        tbody.innerHTML = tbody.innerHTML + emptyPayment
                    }
                }

                tbody.innerHTML = tbody.innerHTML + paymentFooter
                // Append the cloned HTML to the document body
                div = clonedHtmlElement.querySelector(".termsCondEng")
                divAr = clonedHtmlElement.querySelector(".termsCondAr")
                div.innerHTML = `
                <span>• <br/> </span>
                <span>• <br/> </span>
                <span>• <br/> </span>
                <span>• <br/> </span>
                <span>• <br/> </span>
                `
                divAr.innerHTML = `
                <span>• <br/> </span>
                <span>• <br/> </span>
                <span>• <br/> </span>
                <span>• <br/> </span>
                <span>• <br/> </span>
                `
                document.querySelector(".container").appendChild(clonedHtmlElement);

            } else {
                console.log("x not reached")
                var htmlElement = document.querySelectorAll(".invoice")
                if (htmlElement[x-1]) {
                    var clonedHtmlElement = htmlElement[x-1];
                } else {
                    var clonedHtmlElement = htmlElement[0].cloneNode(true);
                    emptyProducts(clonedHtmlElement)
                    emptyTermsCond(clonedHtmlElement)
                    updatePageNumber()

                }
                var clonePaymentTable = clonedHtmlElement.querySelector('#payments')
                var tbody = clonePaymentTable.querySelector('tbody');
                if (!tbody) {
                tbody = document.createElement('tbody');
                table.appendChild(tbody);
                }
                tbody.innerHTML = `
                <tr style="border:0;border-bottom:1px;border-style:solid; border-color:#000; text-align:left;">
                <td style="width:25%; padding-left:5px; font-size:10px;">Date</td>
                <td style="width:25%; font-size:10px;">Type</td>
                <td style="width:25%; font-size:10px" ;> Paid</td>
                <td style="width:25%; font-size:10px" ;> Balance</td>
                </tr>
                `
                tbody.innerHTML = paymentHeader;
                while (paymentsAdded < maxPayment*x && index < paymentsArray.length) {
                    rows = `<tr>` + paymentsArray[index] + `</tr>`
                    tbody.innerHTML = tbody.innerHTML + rows
                    paymentsAdded++
                    index = index + 1
                }



                tbody.innerHTML = tbody.innerHTML + paymentFooter
                // Append the cloned HTML to the document body
                div = clonedHtmlElement.querySelector(".termsCondEng")
                divAr = clonedHtmlElement.querySelector(".termsCondAr")
                div.innerHTML = `
                <span>• <br/> </span>
                <span>• <br/> </span>
                <span>• <br/> </span>
                <span>• <br/> </span>
                <span>• <br/> </span>
                `
                divAr.innerHTML = `
                <span>• <br/> </span>
                <span>• <br/> </span>
                <span>• <br/> </span>
                <span>• <br/> </span>
                <span>• <br/> </span>
                `
                document.querySelector(".container").appendChild(clonedHtmlElement);
            }


        }

    } else {
        // first page limit payments
        var htmlElement = document.querySelectorAll(".invoice")[0]
        table = document.getElementById('payments')
        var tbody = table.querySelector('tbody');
        if (!tbody) {
        tbody = document.createElement('tbody');
        table.appendChild(tbody);
        }
        tbody.innerHTML = paymentHeader;
        paymentsAdded = 0
        index = 0
        while (paymentsAdded < maxPayment && index < paymentsArray.length) {
            rows = `<tr>` + paymentsArray[index] + `</tr>`
            tbody.innerHTML = tbody.innerHTML + rows
            paymentsAdded++
            index = index + 1
        }

        remainingPayments = maxPayment - paymentsAdded
        console.log("integer", maxPayment, paymentsAdded)
        console.log(x,remainingPayments)
        if (remainingPayments <= maxPayment) {
            for (i = 0; i < remainingPayments; i++) {
                console.log("507")
                tbody.innerHTML = tbody.innerHTML + emptyPayment
            }
        }

        tbody.innerHTML = tbody.innerHTML + paymentFooter
}

    //manage for t & c
    if (termsCondCount > maxTerms) {

        // first page limit
        var htmlElement = document.querySelectorAll(".invoice")[0]
        console.log("html element: ", htmlElement)

        div = htmlElement.querySelector(".termsCondEng")
        div.innerHTML = ""

        divAr = htmlElement.querySelector(".termsCondAr")
        divAr.innerHTML = ""

        TCadded = 0
        index = 0
        while (TCadded < maxTerms) {
            data = `<span>` + termsCondArrayEng[index] + `</span>`
            dataAr = `<span>` + termsCondArrayAr[index] + `</span>`
            div.innerHTML = div.innerHTML + data
            divAr.innerHTML = div.innerHTML + dataAr
            TCadded++
            index = index + 1
        }


        iterations = Math.ceil(termsCondCount / maxTerms)
        console.log("Terms and Cond  Iterations: " + iterations)
        for (var x = 2; x <= iterations; x++) {
            // Get the reference to the <html> element
            console.log("x ", x, "iterations: ", iterations  )
            if (x == iterations) {
                console.log("x=iterations")
                var htmlElement = document.querySelectorAll(".invoice")
                if (htmlElement[x-1]) {
                    var clonedHtmlElement = htmlElement[x-1];
                } else {
                    var clonedHtmlElement = htmlElement[0].cloneNode(true);
                    emptyProducts(clonedHtmlElement)
                    emptyPayments(clonedHtmlElement)
                    updatePageNumber()

                }
                var cloneDiv = clonedHtmlElement.querySelector('.termsCondEng')
                var cloneDivAr = clonedHtmlElement.querySelector('.termsCondAr')
                cloneDiv.innerHTML = ""
                cloneDivAr.innerHTML = ""
                while (TCadded < maxTerms*x && index < termsCondArrayEng.length) {
                    data = `<span>` + termsCondArrayEng[index] + `</span>`
                    dataAr = `<span>` + termsCondArrayAr[index] + `</span>`
                    cloneDiv.innerHTML = cloneDiv.innerHTML + data
                    cloneDivAr.innerHTML = cloneDivAr.innerHTML + dataAr
                    TCadded++
                    index = index + 1
                }

                remainingTC = (maxTerms*x) - TCadded
                console.log(maxTerms, TCadded)
                console.log(x,remainingTC)

                if (remainingTC <= maxTerms) {
                    for (i = 0; i < remainingTC; i++) {
                        data = `<span>` + `•` + `<br> </span>`
                        dataAr = `<span>` + `•` + `<br> </span>`
                        cloneDiv.innerHTML = cloneDiv.innerHTML + data
                        cloneDivAr.innerHTML = cloneDivAr.innerHTML + dataAr
                    }
                }

                // Append the cloned HTML to the document body
                document.querySelector(".container").appendChild(clonedHtmlElement);
            } else {
                var htmlElement = document.querySelectorAll(".invoice")
                if (htmlElement[x-1]) {
                    var clonedHtmlElement = htmlElement[x-1];
                } else {
                    var clonedHtmlElement = htmlElement[0].cloneNode(true);
                    emptyProducts(clonedHtmlElement)
                    updatePageNumber()

                }
                var cloneDiv = clonedHtmlElement.querySelector('.termsCondEng')
                var cloneDivAr = clonedHtmlElement.querySelector('.termsCondAr')
                while (TCadded < maxTerms*x && index < termsCondArrayEng.length) {
                    data = `<span>` + termsCondArrayEng[index] + `</span>`
                    dataAr = `<span>` + termsCondArrayAr[index] + `</span>`
                    cloneDiv.innerHTML = cloneDiv.innerHTML + data
                    cloneDivAr.innerHTML = cloneDivAr.innerHTML + dataAr
                    TCadded++
                    index = index + 1                   }
                document.querySelector(".container").appendChild(clonedHtmlElement);
            }


        }

    } else {

    }



}


renderInvoice()
