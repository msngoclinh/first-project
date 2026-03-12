var btns = document.querySelectorAll(".block-body");
var form_fix3 = document.querySelector("#fix");
// console.log(form_fix.fix-form) ;

function _close() {
    var close_btn = document.querySelector(".ti-close");
    close_btn.addEventListener('click', function () {
        var close_form = document.querySelectorAll(".fix-form");
        close_form.forEach(function (close_form) {
            close_form.style.display = 'none';
        })
    }, 100)
}

/* Fix it */
var btn_2 = function () {
        document.querySelectorAll(".ti-new-window").forEach(function(e) {
        var parent = e.parentElement.parentElement;
        var form = parent.querySelector("#information-form");
        var open = e.addEventListener('click', function () {

            var close_form = document.querySelectorAll(".fix-form");
            close_form.forEach(function (close_form) {
                close_form.style.display = 'flex';
            })
           

        })
    })

}

var img = function({name,img,address,price,qty}){
    var anh = document.getElementById("product_image") ;
    if(anh)
    {
       var link1 = document.createElement("a") ; 
       link1.href = address ;
       var link2 = "<img src ="+"'" + img +"'" + ">"; 
       link1.innerHTML = link2  ; 
       anh.appendChild(link1) ; 
    }
}

var name_produc = function({name,img,address,price,qty}){
    var name_p = document.getElementById("item") ;
    if(name_p)
    {
       var link1 = document.createElement("a") ; 
       link1.href = address ;
       var link2 = "<strong style='color:black'; >"+name + "</strong>"; 
       link1.innerHTML = link2  ; 
       name_p.appendChild(link1) ; 
    }
}

var get_price = function ({name,img,address,price,qty}){
    var name_p = document.getElementById("price") ;
    if(name_p)
    {
    name_p.innerHTML = "<p>Price:</p>"+price ; 
    }
}

var get_total = function ({name,img,address,price,qty}){
    var name_p = document.getElementById("total") ;
    var number = qty ; 
    if(name_p)
    {  
        var sum = parseInt(price) * parseInt(number)  ;
        var link2 = "<strong>"+ sum+ "USD</strong>"; 
        name_p.innerHTML = link2 ; 
    }
    
}



function return_index() {
    window.location = "index.html";
}



btn_2();


    