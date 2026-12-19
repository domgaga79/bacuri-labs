<style>
.container {
  width: 100%;
  height: 100%;
}

.rocket {
  position: absolute;
  bottom: 0px;
  left: 1160px;
  transform: rotate(0deg);
  animation: move 4000ms ease-out;
}

@keyframes move {
  0% {
    margin-left: -1260px;
    transform: rotate(90deg);
    bottom: 20px;
  }

  45% {
    transform: rotate(90deg);
    bottom: 20px;
  }

  55% {
    transform: rotate(90deg);
    bottom: 20px;
  }

  65% {
	bottom: 20px;
  }
  
  70% {
    transform: rotate(3deg);
	bottom: 20px;
  }
  
  80% {
    margin-left: 0px;
    transform: rotate(0deg);
	bottom: 20px;
  }
  
  100% {
      bottom: 0px;
  }
  
  
}

</style>


<div class="container">
    <div class="rocket">
		<img src="foguete.png" width="75px" />
    </div>
</div>