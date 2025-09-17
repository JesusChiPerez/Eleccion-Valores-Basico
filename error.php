<audio id="error" src="./mp3/error.mp3" autoplay="true"></audio>

<script type="text/javascript">
  var impresion = document.getElementById("error");
  function sleep(ms) {
  return new Promise(resolve => setTimeout(resolve, ms));
}

async function demo() {
  console.log('Taking a break...');
  await sleep(500);
  console.log('Two seconds later');
  self.parent.location = './index.php';
}

demo();



  error.play();
</script>