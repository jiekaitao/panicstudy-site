<html>
  <header>
    <style>
    body {
      background-color: #95e7d6;
      font-size: 10px;
      overflow: hidden;
    }
    
    .shadow, .dot {
      position: absolute;
      margin: auto;
      top: 0;
      right: 0;
      bottom: 0;
      left: 0;
    }
    
    .dot {
      height: 3em;
      background-color: white;
      border-radius: 3em;
      width: 42em;
      transform: scale(0.3);
      animation: dot 3s cubic-bezier(0.175, 0.52, 0.1, 1) infinite;
      transform-origin: center center;
    }
    
    .shadow {
      width: 42em;
      height: 1.2em;
      background-color: rgba(0, 0, 0, 0.085);
      border-radius: 100%;
      transform: scale(1, 0.4) translate(0, 10em);
      animation: shadow 3s cubic-bezier(0.175, 0.52, 0.1, 1) infinite;
    }
    
    @keyframes dot {
      20% {
        width: 1em;
        transform: scale(0.7);
      }
      30% {
        transform: scale(1);
        border-radius: 3em;
      }
      40% {
        transform: scale(1) translateY(-1.5em);
        border-radius: 0.2em;
        transform-origin: center center;
      }
      50% {
        transform: scale(1) translateY(-1.5em) rotateZ(-90deg);
        transform-origin: 50% 3em;
      }
      60% {
        transform: scale(1) translateY(-1.5em) rotateZ(90deg);
        transform-origin: 50% 3em;
      }
      70% {
        transform: scale(1) translateY(-1.5em) rotateZ(0deg);
      }
      80% {
        transform: scale(1) translateY(0em);
        border-radius: 0.2em;
      }
      90% {
        width: 3em;
        transform-origin: center center;
        transform: scale(0.3);
        border-radius: 1em;
      }
      100% {
        width: 42em;
      }
    }
    @keyframes shadow {
      20% {
        width: 1em;
        transform: scale(1, 0.4) translate(0, 10em);
      }
      30% {
        transform: scale(3, 0.4) translate(0, 10em);
      }
      40% {
        transform: scale(3, 0.4) translate(0, 10em);
      }
      50% {
        transform: scale(3, 0.4) translate(-2.5em, 10em);
      }
      60% {
        transform: scale(3, 0.4) translate(2.5em, 10em);
      }
      70% {
        transform: scale(3, 0.4) translate(0, 10em);
      }
      80% {
        transform: scale(3, 0.4) translate(0, 10em);
      }
      90% {
        width: 1em;
        transform: scale(1, 0.4) translate(0, 10em);
      }
      100% {
        width: 14em;
        transform: scale(1, 0.4) translate(0, 10em);
      }
    }

    </style>
  </header>

  <body>
    <div class="dot"></div>
    <center>
      <br>
      <br>
      <br>
      <br>
      <br>
      <br>
      <br>
      <br>
      <br>
      <br>
      <br>
      <h1 style='color: white; font-size: 5em;'>Sorry! This is still being worked on. 
        <br>It's either this or reading Huckleberry Finn. 
        <br>And I need to raise my english grade, among other things. :(</h1><br><br>
      <a href='https://<?php echo $_SERVER["HTTP_HOST"]; ?>' style='font-size: 5em;'> Back Home</a>
    </center>
<div class="shadow"></div>
  </body>
</html>