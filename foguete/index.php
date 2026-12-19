<!DOCTYPE html>
<html lang="pt-BR">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="foguete.png" type="image/png">
    
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>

<style>
  
:root{
    --altura: '';
    --altura2: '';
    --largura: '';
    --largura2: '';
}

body {
	background-color: black;
	padding: 0;
	margin: 0;
}

.rocket {
  position: absolute;
  right: 0;
  bottom: 0;
  animation: move 4000ms ease-out;
  cursor: pointer;
}

.rocket2 {
  position: absolute;
  right: 0;
  top: 0;
  animation: move2 4000ms ease-out;
  cursor: pointer;
  transform: rotate(180deg);
}

.rocket3 {
  position: absolute;
  left: 0;
  top: 0;
  animation: move3 4000ms ease-out;
  cursor: pointer;
  transform: rotate(180deg);
}

.rocket4 {
  position: absolute;
  left: 0;
  bottom: 0;
  animation: move4 4000ms ease-out;
  cursor: pointer;
}



@keyframes move {
  0% {
    right: var(--largura);
    bottom: 0;
    transform: rotate(0deg);
  }
  
  20% {
    right: var(--largura);
    transform: rotate(90deg);
    bottom: 50px;
  }

  60% {
    transform: rotate(90deg);
  }
  
  80% {
    right: 0;
    transform: rotate(0deg);
	bottom: 50px;
  }
  
  100% {
    right: 0;
    bottom: 0;
    transform: rotate(0deg);
  }  
}


@keyframes move2 {
  0% {
    top: var(--altura);
    right: 0;
    transform: rotate(0deg);
  }
  
  60% {
    transform: rotate(0deg);
    right: 0;
  }
  
  80% {
    top: 50px;
    right: 0;;
    transform: rotate(-180deg);
  }
  
  100% {
    top: 0;
    right: 0;
    transform: rotate(-180deg);
  }
}


@keyframes move3 {
  0% {
    top: 0;
    left: var(--largura);
    transform: rotate(-180deg);
  }
  
  20% {
    top: 50px;
    left: var(--largura);
    transform: rotate(-90deg);
  }
  
  60% {
    top: 50px;
    transform: rotate(-90deg);
  }
  
  80% {
    top: 50px;
    left: 0;
    transform: rotate(-180deg);
  }
  
  100% {
    top: 0;
    left: 0;
    transform: rotate(-180deg);
  }
}



@keyframes move4 {
  0% {
    bottom: var(--altura);
    left: 0;
    transform: rotate(180deg);
  }
  
  60% {
    transform: rotate(180deg);
    left: 0;
  }
  
  80% {
    bottom: 50px;
    left: 0;
    transform: rotate(0deg);
  }
  
  100% {
    bottom: 0;
    left: 0;
    transform: rotate(0deg);
  }
}

</style>
</head>

<body>

	<div class="container">
		<div id="div_foguete" class="rocket">
			<img class="foguete" src="foguete.gif" width="150px" />
		</div>
	</div>
	
	<script>
        var root = document.documentElement
        var coordenadas = document.querySelector(".foguete").getBoundingClientRect()
        var altura_calc = coordenadas.top
        var largura_calc = window.innerWidth
        
        altura = altura_calc+'px'
        largura = largura_calc-150+'px'
	    root.style.setProperty('--altura', altura)
	    root.style.setProperty('--largura', largura)
	    
        setTimeout(() => {
            $(".foguete").attr('src', "foguete_stop.gif")
            		
    		$(".foguete").click(function(){
    		    $("#div_foguete").removeClass("rocket").addClass("rocket2")
                $(".foguete").attr('src', "foguete.gif")
                
                setTimeout(() => {
                    $(".foguete").attr('src', "foguete_stop.gif")
                    $(".foguete").removeClass("foguete").addClass("foguete2")

                    
            		$(".foguete2").click(function(){
                        var root = document.documentElement
                        var coordenadas = this.getBoundingClientRect()
                        var altura_calc = coordenadas.top
                        var largura_calc = coordenadas.left
                        
                        altura = altura_calc-50+'px'
                        largura = largura_calc+'px'
                        largura2 = largura_calc-50+'px'
                        
                	    root.style.setProperty('--altura', altura)
                	    root.style.setProperty('--largura', largura)
                	    root.style.setProperty('--largura2', largura2)
	    
            		    $("#div_foguete").removeClass("rocket2").addClass("rocket3")
                        $(".foguete2").attr('src', "foguete.gif")
                        
                        setTimeout(() => {
                            $(".foguete2").attr('src', "foguete_stop.gif")
                            $(".foguete2").removeClass("foguete2").addClass("foguete3")
                            
                                
                            $(".foguete3").click(function(){
                                var altura_calc = window.innerHeight
                                var largura_calc = window.innerWidth
                                    
                                largura = largura_calc-150+'px'
                                largura2 = largura_calc+200+'px'
                                
                                altura = altura_calc-150+'px'
                                altura2 = altura_calc-200+'px'
                                
                        	    root.style.setProperty('--altura', altura)
                        	    root.style.setProperty('--altura2', altura2)
                                
                        	    root.style.setProperty('--largura', largura)
                        	    root.style.setProperty('--largura2', largura2)
                        	    
        	    
                    		    $("#div_foguete").removeClass("rocket3").addClass("rocket4")
                                $(".foguete3").attr('src', "foguete.gif")
                                
                                setTimeout(() => {
                                    $(".foguete3").attr('src', "foguete_stop.gif")
                                    $(".foguete3").removeClass("foguete3").addClass("foguete4")

                                    setTimeout(() => {
                                        $(".foguete4").attr('src', "foguete_stop.gif")
                                        
                                        
                                        
                                        //$("#div_foguete").click(function(){
                                        //    alert("Acabou a querosene!")
                                        //})
                                        
                                    }, 4000)
                                    
                                    $(".foguete4").click(function(){
                                        //$("#div_foguete").removeClass("rocket4").addClass("rocket")
                                        //$(".foguete4").removeClass("foguete3").addClass("foguete")
                                        //$(".foguete").click()
                                        
                                        window.location.reload()
                                    })
                                    
                                }, 4000)
                            })
                            
                        }, 4000)
                    })
                    
                }, 4000)
    		})
        }, 4000)

	</script>

	
</body>
</html>