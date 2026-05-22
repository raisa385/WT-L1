function loadData()
{
    var xhr= new XMLHttpRequest();

    xhr.open("GET","DataTransaction_data.php",true);
    xhr.onload=function()
    {
        if(xhr.status==200)
        {
            var data=JSON.parse(xhr.responseText);
            document.getElementById("Result").innerHTML;
        }
    };
    xhr.send();
}