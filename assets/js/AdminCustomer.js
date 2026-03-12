var btns = document.querySelectorAll(".block-body");

var btn = function()
{
    btns.forEach(function(btns){
        btns.addEventListener('click',function()
        {
            if(btns.classList.contains("ti-unlock"))
            {
            if(confirm("Are you sure to lock this account ?")){
            btns.classList.remove("ti-unlock") ;
            btns.classList.add("ti-lock") ;
            alert("locked");
            }
     
            }
            else
            {
                if(confirm("Are you sure to unlock this Account  ?")){
                    btns.classList.remove("ti-lock") ;
                    btns.classList.add("ti-unlock") ;
                    alert("Unlocked");
                }
               
            }
        })
    })
}
function return_index()
{
    window.location= "index.html" ;
}
btn() ; 