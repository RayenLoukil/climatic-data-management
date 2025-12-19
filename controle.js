function test1(){
    stas = document.getElementById("stas").selectedIndex
    sais = document.getElementById("sais").selectedIndex
    ann= document.getElementsByName("ann")
    temp = document.getElementById("temp").value
    plui = document.getElementById("plui").value
    
    if (!(stas!=0)){
        alert("select obligatoire station")
        return false
    }
       
    if (!(sais != 0)){
        alert("select obligatoire saision")
        return false
    }
    
    if (!(ann[0].checked || ann[1].checked )){
        alert("select obligatoire annee")
        return false
    }
    if (!(Number(temp)>-5 && Number(temp)<50)){
        alert("temp entre -5 et 50")
        return false
    }
    
    if (!(Number(plui)>=0)){    
        alert("plui entier positif ou nul")
        return false
    }
}



function test2(){

    stas = document.getElementById("stas").selectedIndex
    clim= document.getElementsByName("clim")

    if (!(stas!=0)){
        alert("select obligatoire station")
        return false
    }


    if (!(clim[0].checked || clim[1].checked )){
        alert("select obligatoire climatique")
        return false
    }


}