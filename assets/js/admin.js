var btns = document.querySelectorAll(".block-body");


var form_fix = document.getElementById("fix-form-all");
var form_fix2 = form_fix.querySelector("#main_form");
var form_fix3 = form_fix2.querySelector("#fix");
// console.log(form_fix.fix-form) ;

function _close() {
    var close_btn = document.querySelector(".ti-close");
    close_btn.addEventListener('click', function () {
        var close_form = document.querySelectorAll(".fix-form");
        close_form.forEach(function (close_form) {
            close_form.style.display = 'none';
        })
        if (form_fix3["fled_select"].querySelector("#selecter_1").hasAttribute("selected")) {
            form_fix3["fled_select"].querySelector("#selecter_1").removeAttribute("selected");
        }
        else if (form_fix3["fled_select"].querySelector("#selecter_2").hasAttribute("selected")) {
            form_fix3["fled_select"].querySelector("#selecter_2").removeAttribute("selected");
        }
    }, 100)
}


var btn = function () {
    btns.forEach(function (btns) {
        btns.addEventListener('click', function () {
            if (btns.classList.contains("ti-unlock")) {
                if (confirm("Xác nhận chặn tài khoản ?")) {
                    btns.classList.remove("ti-unlock");
                    btns.classList.add("ti-lock");
                    alert("Đã chặn");
                }

            }
        })
    })
}
var btn_1 = function () {
    var btns_1 = document.querySelectorAll(".ti-dropbox");
    btns_1.forEach(function (btns_1) {
        btns_1.onclick = function () {
            if (confirm("Are you sure to delete ?")) {
                var parent_btn = btns_1.parentElement.parentElement;
                parent_btn.style.display = 'none';
                alert("Deleted");
            }
        }
    })
}
var btn_2 = function () {
    document.querySelectorAll(".ti-settings").forEach(function (e) {
        var parent = e.parentElement.parentElement;
        var form = parent.querySelector("#imformation-form");
        var open = e.addEventListener('click', function () {

            var close_form = document.querySelectorAll(".fix-form");
            close_form.forEach(function (close_form) {
                close_form.style.display = 'flex';
            })
            form_fix3["id"].value = form["id"].value;
            form_fix3["name-product"].value = form["product-name"].value;
            form_fix3["number_phone"].value = form["product-number"].value;
            form_fix3["src"].src = form["src"].src;
            form_fix3["Price"].value = form["product-Price"].value;

            if (form["product-statusr"].value == "stocking") {
                const a = document.createAttribute("selected");
                form_fix3["fled_select"].querySelector("#selecter_1").setAttributeNode(a);
            }
            else {
                const a = document.createAttribute("selected");
                form_fix3["fled_select"].querySelector("#selecter_2").setAttributeNode(a);
            }
            var btn_aplly = document.getElementById("aplly");
            var btn_cancel = document.getElementById("cancel");

            btn_aplly.onclick = function () {
                form["id"].value = form_fix3["id"].value;
                form["src"].src = form_fix3["src"].src;
                form["product-Price"].value = form_fix3["Price"].value;
                form["product-name"].value = form_fix3["name-product"].value;
                form["product-number"].value = form_fix3["number_phone"].value;
                if (form_fix3["fled_select"].value != form["product-statusr"].value) {
                    form["product-statusr"].value = form_fix3["fled_select"].value;
                }
                var close_form = document.querySelectorAll(".fix-form");
                close_form.forEach(function (close_form) {
                    close_form.style.display = 'none';
                })
                if (form_fix3["fled_select"].querySelector("#selecter_1").hasAttribute("selected")) {
                    form_fix3["fled_select"].querySelector("#selecter_1").removeAttribute("selected");
                }
                else {
                    form_fix3["fled_select"].querySelector("#selecter_2").removeAttribute("selected");
                }
                var close_form = document.querySelectorAll(".fix-form");
                close_form.forEach(function (close_form) {
                    close_form.style.display = 'none';
                })
            }
            btn_cancel.onclick = function () {
                if (form_fix3["fled_select"].querySelector("#selecter_1").hasAttribute("selected")) {
                    form_fix3["fled_select"].querySelector("#selecter_1").removeAttribute("selected");
                }
                else if (form_fix3["fled_select"].querySelector("#selecter_2").hasAttribute("selected")) {
                    form_fix3["fled_select"].querySelector("#selecter_2").removeAttribute("selected");
                }
                var close_form = document.querySelectorAll(".fix-form");
                close_form.forEach(function (close_form) {
                    close_form.style.display = 'none';
                })
            }

        })
    })

}


var b = document.getElementById("btn-add");
b.onclick = function () {
    var close_form = document.querySelectorAll(".fix-form");
    close_form.forEach(function (close_form) {
        close_form.style.display = 'flex';
    })

    var btn_aplly = document.getElementById("aplly");
    var btn_cancel = document.getElementById("cancel");

    var form = document.getElementById("body");
    var newelement = document.createElement("tr")
    newelement.classList.add("imformation");

    btn_aplly.onclick = function () {
        var s = `<form action="" id="imformation-form" 
        class="imformation-form" accept-charset="UTF-8 " novalidate="novalidate"><td class="customer-account-id product-id"><input type="text" name="id" value="${form_fix3["id"].value}" readonly style="border: 0px;"></td><td id="customer-account-name product-name" class="customer-account-name product-name"><input type="text" name="product-name" value="${form_fix3["name-product"].value}" readonly style="border: 0px;">
        </td><td id="customer-account-pass product-img" class="customer-account-pass product-img"><img name="src"src="${form_fix3["img_address"].src}" alt=""></td>
        <td id="customer-account-pass product-number" class="customer-account-pass product-number">
        <input type="text" name="product-number" value="${form_fix3["number_phone"].value}" readonly style="border: 0px;">
        </td><td id="customer-account-pass product-status" class="customer-account-pass product-status">
        <input type="text" name="product-statusr" value="${form_fix3["fled_select"].value}" readonly style="border: 0px;">
        </td><td id="customer-account-pass product-Price" class="customer-account-pass product-Price">
        <input type="text" name="product-Price" value="${form_fix3["Price"].value}" readonly style="border: 0px;"></td>
        <td id="customer-account-pass product-fix" class="customer-account-pass product-fix">
        <i class="ti-settings" onclick="btn_2()"></i></td>
        <td class="block product-delete"><i class="ti-dropbox " onclick="btn_1()"></i></td></form> ` ;
        newelement.innerHTML = s;
        form.appendChild(newelement);

        // var form_add = newelement.querySelector("#imformation-form") ;
        // form_add["id"].value = form_fix3["id"].value ; 
        // form_add["product-name"].value  = form_fix3["name-product"].value ; 
        // form_add["number_phone"].value = form_fix3["number_phone"].value  ; 
        // form_add["src"].src = form_fix3["img_address"].value   ; 
        // form_add["product-Price"].value = form_fix3["Price"].value ;
        // form_add["product-statusr"].value = form_fix3["fled_select"].value ; 
        alert("add ss");

        var close_form = document.querySelectorAll(".fix-form");
        close_form.forEach(function (close_form) {
            close_form.style.display = 'none';
        })
    }


    btn_cancel.onclick = function () {
        var close_form = document.querySelectorAll(".fix-form");
        close_form.forEach(function (close_form) {
            close_form.style.display = 'none';
        })
    }
}

function return_index() {
    window.location = "index.html";
}
btn_1();


btn_2();

b.onclick = function () {
    var close_form = document.querySelectorAll(".fix-form");
    close_form.forEach(function (close_form) {
        close_form.style.display = 'flex';
    })

    var btn_aplly = document.getElementById("aplly");
    var btn_cancel = document.getElementById("cancel");

    var form = document.getElementById("body");
    var newelement = document.createElement("tr")
    newelement.classList.add("imformation");

    btn_aplly.onclick = function () {
        var s = `<form action="" id="imformation-form" 
        class="imformation-form" accept-charset="UTF-8 " novalidate="novalidate"><td class="customer-account-id product-id"><input type="text" name="id" value="${form_fix3["id"].value}" readonly style="border: 0px;"></td><td id="customer-account-name product-name" class="customer-account-name product-name"><input type="text" name="product-name" value="${form_fix3["name-product"].value}" readonly style="border: 0px;">
        </td><td id="customer-account-pass product-img" class="customer-account-pass product-img"><img name="src"src="${form_fix3["img_address"].src}" alt=""></td>
        <td id="customer-account-pass product-number" class="customer-account-pass product-number">
        <input type="text" name="product-number" value="${form_fix3["number_phone"].value}" readonly style="border: 0px;">
        </td><td id="customer-account-pass product-status" class="customer-account-pass product-status">
        <input type="text" name="product-statusr" value="${form_fix3["fled_select"].value}" readonly style="border: 0px;">
        </td><td id="customer-account-pass product-Price" class="customer-account-pass product-Price">
        <input type="text" name="product-Price" value="${form_fix3["Price"].value}" readonly style="border: 0px;"></td>
        <td id="customer-account-pass product-fix" class="customer-account-pass product-fix">
        <i class="ti-settings" onclick="btn_2()"></i></td>
        <td class="block product-delete"><i class="ti-dropbox " onclick="btn_1()"></i></td></form> ` ;
        newelement.innerHTML = s;
        form.appendChild(newelement);

        // var form_add = newelement.querySelector("#imformation-form") ;
        // form_add["id"].value = form_fix3["id"].value ; 
        // form_add["product-name"].value  = form_fix3["name-product"].value ; 
        // form_add["number_phone"].value = form_fix3["number_phone"].value  ; 
        // form_add["src"].src = form_fix3["img_address"].value   ; 
        // form_add["product-Price"].value = form_fix3["Price"].value ;
        // form_add["product-statusr"].value = form_fix3["fled_select"].value ; 
        alert("add ss");


        var close_form = document.querySelectorAll(".fix-form");
        close_form.forEach(function (close_form) {
            close_form.style.display = 'none';
        })
    }



    btn_cancel.onclick = function () {
        var close_form = document.querySelectorAll(".fix-form");
        close_form.forEach(function (close_form) {
            close_form.style.display = 'none';
        })

    }
}






var pre = document.querySelector("#page_pre");
var next = document.querySelector("#page_next");
var oject = [
    [
        {
            id: "#111",
            name: "Iphone X",
            tag: "Iphone",
            qty: "80",
            sold:"10",
            src: "assest/img/products/Bearbrick/bearbrickSR20th.jfif",
            Price: "290$",
            status: "in stock"
        },
        {
            id: "#112",
            name: "Iphone XS",
            tag: "Iphone",
            qty: "80",
            sold:"50",
            src: "assest/img/products/Bearbrick/bearbrickSR20th.jfif",
            Price: "290$",
            status: "in stock"
        },
        {
            id: "#113",
            name: "Iphone XS Max",
            tag: "Iphone",
            qty: "80",
            sold:"80",
            src: "assest/img/products/Bearbrick/bearbrickSR20th.jfif",
            Price: "290$",
            status: "out of stock"
        },
        {
            id: "#114",
            name: "Iphone 11",
            tag: "Iphone",
            qty: "80",
            sold:"7",
            src: "assest/img/products/Bearbrick/bearbrickSR20th.jfif",
            Price: "290$",
            status: "in stock"
        },
        {
            id: "#115",
            name: "Iphone 11 Pro",
            tag: "Iphone",
            qty: "80",
            sold:"7",
            src: "assest/img/products/Bearbrick/bearbrickSR20th.jfif",
            Price: "290$",
            status: "in stock"
        },
        {
            id: "#116",
            name: "Iphone 11 Pro Max",
            tag: "Iphone",
            qty: "80",
            sold:"11",
            src: "assest/img/products/Bearbrick/bearbrickSR20th.jfif",
            Price: "290$",
            status: "in stock"
        }
    ],
    [
        {
            id: "#117",
            name: "Iphone 12",
            tag: "Iphone",
            qty: "80",
            sold:"11",
            src: "assest/img/products/Bearbrick/bearbrickSR20th.jfif",
            Price: "290$",
            status: "in stock"
        },
        {
            id: "#118",
            name: "Iphone 12 Pro",
            tag: "Iphone",
            qty: "80",
            sold:"11",
            src: "assest/img/products/Bearbrick/bearbrickSR20th.jfif",
            Price: "290$",
            status: "in stock"
        },
        {
            id: "#119",
            name: "Iphone 12 Pro Max",
            tag: "Iphone",
            qty: "80",
            sold:"11",
            src: "assest/img/products/Bearbrick/bearbrickSR20th.jfif",
            Price: "290$",
            status: "in stock"
        },
        {
            id: "#120",
            name: "Iphone 13",
            tag: "Iphone",
            qty: "80",
            sold:"11",
            src: "assest/img/products/Bearbrick/bearbrickSR20th.jfif",
            Price: "290$",
            status: "in stock"
        },
        {
            id: "#121",
            name: "Iphone 13 Pro",
            tag: "Iphone",
            qty: "80",
            sold:"11",
            src: "assest/img/products/Bearbrick/bearbrickSR20th.jfif",
            Price: "290$",
            status: "in stock"
        },
        {
            id: "#122",
            name: "Iphone 13 Pro Max",
            tag: "Iphone",
            qty: "90",
            sold:"11",
            src: "assest/img/products/Bearbrick/bearbrickSR20th.jfif",
            Price: "290$",
            status: "in stock"
        }
    ],


]
var page = document.querySelector(".number-page").innerText
pre.onclick = function () {
    ;
    page = parseInt(page);
    if (page > 1) {
        page--;
        update_page(oject[page - 1]);
    }
    else
        page = 1;
    document.querySelector(".number-page").innerText = page;
    update_page(oject[page - 1]);

}
next.onclick = function () {
    page = parseInt(page);
    if (page >= 1 && page < 2) {
        page++;
        update_page(oject[page - 1]);
    }
    else {
        page = 2;
    }
    document.querySelector(".number-page").innerText = page;

}



var form = document.querySelectorAll(".imformation-form")

function update_page(oject_1) {
    var i = 0;
    form.forEach(function (form) {
        form["id"].value = oject_1[i].id;
        form["product-name"].value = oject_1[i].name;
        form["product-tag"].value = oject_1[i].tag;
        form["product-qty"].value = oject_1[i].qty;
        form["product-sold"].value = oject_1[i].sold;
        form["src"].src = oject_1[i].src;
        form["product-Price"].value = oject_1[i].Price;
        form["product-statusr"].value = oject_1[i].status;
        i++;
    })
}

update_page(oject[0]);