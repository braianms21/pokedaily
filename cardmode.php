<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $pokem = $_POST['pokem'];
    
    
    if ($pokem === "Alakazam") {
        $_SESSION['resultado'] = 'acertou';
    } else {
        $_SESSION['resultado'] = 'errou';
    }
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

$resultado = $_SESSION['resultado'] ?? null;
unset($_SESSION['resultado']);
?>




<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cartão</title>
    <link rel="stylesheet" href="./style.css">
    <link rel="icon" type="image/svg" href="./Poké_Ball_icon.svg">

</head>
<body>


<?php if ($resultado === "acertou"): ?>
    <div id="modal" class="modal show">
        <div class="modal-box">✅ Você acertou!</div>
    </div>
    <script>
        document.getElementById('modal').addEventListener('click', () => {
            window.location.href = 'revelar.php';
        });
    </script>

<?php elseif ($resultado === "errou"): ?>
    <div id="modal" class="modal show">
        <div class="modal-box">❌</div>
    </div>
    <script>
        document.getElementById('modal').addEventListener('click', () => {
            document.getElementById('modal').classList.remove('show');
        });
    </script>

<?php endif; ?>
<div class="voltar ">
<a href="index.html"><img src="home-1-svgrepo-com.svg" alt=""></a>



</div>

<div class="header">
<h1>CARTÃO</h1>



</div>
<br> <br>
<div class="card">
<img  src="./MEP_EN_9.png" alt="fotocard">

<br>
</div>
<br>
 <style>
    .select-box { position: relative; display: block; width: 700px;
  margin: 0 auto; padding: 10px; }
    .dropdown {
    display: none;
  position: absolute;  
  z-index: 100;       
  min-width: 100%;
  background: #fff;
  border: 1px solid #ccc;
  max-height: 130px;
  overflow-y: auto; 
    }
    .dropdown.show { display: block; }
    .option { padding: 6px 10px; cursor: pointer; white-space: nowrap; }
    .option.highlighted { background: #e8e8e8; }
    .no-results { padding: 6px 10px; color: black; }


    .option:hover { background: #e8e8e8; }

    input {
  border: 2px solid white;
  border-radius: 10px;
  outline: none;
  background: white;
  width: 300px;
color: black;
  text-shadow: none;
  height: 60px;
    }





  </style>

  <div class="select-box main">
    <form action="" method="post">
    <input type="text" name="pokem" id="searchInput" autocomplete="off" placeholder="Selecione o Pokémon"
      oninput="filterOptions()"
      onkeydown="handleKey(event)"
      onfocus="openDropdown()"
      onblur="setTimeout(closeDropdown, 120)" />
    <div class="dropdown main" id="dropdown"></div>
    <button type="submit" class="enviar">
      <img src="./arrow-right-svgrepo-com.svg" alt="go">
    </button>
    </form>  
  </div>


  <script>
   const allOptions = [
  "Bulbasaur", "Ivysaur", "Venusaur", "Charmander", "Charmeleon", "Charizard",
  "Squirtle", "Wartortle", "Blastoise", "Caterpie", "Metapod", "Butterfree",
  "Weedle", "Kakuna", "Beedrill", "Pidgey", "Pidgeotto", "Pidgeot",
  "Ratatta", "Raticate", "Spearow", "Fearow", "Ekans", "Arbok",
  "Pikachu", "Raichu", "Sandshrew", "Sandslash", "Nidoran fêmea", "Nidorina",
  "Nidoqueen", "Nidoran macho", "Nidorino", "Nidoking", "Clefairy", "Clefable",
  "Vulpix", "Ninetails", "Jigglypuff", "Wigglytuff", "Zubat", "Golbat",
  "Oddish", "Gloom", "Vileplume", "Paras", "Parasect", "Venonat", "Venomoth",
  "Diglett", "Dugtrio", "Meowth", "Persian", "Psyduck", "Golduck",
  "Mankey", "Primeape", "Growlith", "Arcainine", "Poliwag", "Poliswirl",
  "Poliwrath", "Abra", "Kadabra", "Alakazam", "Machop", "Machoke", "Machamp",
  "Bellsprout", "Weepinbell", "Victreebell", "Tentacool", "Tentacruel",
  "Geodude", "Graveller", "Golem", "Ponyta", "Rapidash", "Slowpoke", "Slowbro",
  "Magnemite", "Magneton", "Farfetch'd", "Doduo", "Dodrio", "Seel", "Dewgong",
  "Grimer", "Muk", "Shellder", "Cloyster", "Ghastly", "Haunter", "Gengar",
  "Onix", "Drowzee", "Hypno", "Krabby", "Kingler", "Voltorb", "Electrode",
  "Exeggcute", "Exeggutor", "Cubone", "Marowak", "Hitmonlee", "Hitmonchan",
  "Lickatung", "Koffing", "Weezing", "Rhyhorn", "Rhydon", "Chansey",
  "Tangela", "Kangaskhan", "Horsea", "Seadra", "Goldeen", "Seaking",
  "Staryu", "Starmie", "Mr.Mime", "Scyther", "Jinx", "Electrabuzz", "Magmar",
  "Pinsir", "Tauros", "Magikarp", "Gyarados", "Lapras", "Ditto",
  "Eevee", "Vaporeon", "Jolteon", "Flareon", "Porygon", "Omanyte", "Omastar",
  "Kabuto", "Kabutops", "Aerodactyl", "Snorlax", "Articuno", "Zaptos",
  "Moltres", "Dratini", "Dragonair", "Dragonite", "Mewtwo", "Mew"
];

    let selected = null;
    let highlighted = -1;
    let filtered = [...allOptions];

    const input = document.getElementById('searchInput');
    const dropdown = document.getElementById('dropdown');

    function renderOptions() {
      dropdown.innerHTML = '';
      if (filtered.length === 0) {
        dropdown.innerHTML = '<div class="no-results">Nenhum resultado encontrado</div>';
        return;
      }
      filtered.forEach((opt, i) => {
        const div = document.createElement('div');
        div.className = 'option' + (i === highlighted ? ' highlighted' : '');
        div.textContent = opt;
        div.onmousedown = (e) => { e.preventDefault(); selectOption(opt); };
        dropdown.appendChild(div);
      });
    }

    function openDropdown() {
      dropdown.classList.add('show');
      renderOptions();
    }

    function closeDropdown() {
      dropdown.classList.remove('show');
      if (selected && !input.value) input.value = selected;
    }

    function filterOptions() {
      const q = input.value.trim().toLowerCase();
      filtered = q ? allOptions.filter(o => o.toLowerCase().includes(q)) : [...allOptions];
      highlighted = filtered.length > 0 ? 0 : -1;
      openDropdown();
    }

    function selectOption(opt) {
      selected = opt;
      input.value = opt;
      filtered = [...allOptions];
      highlighted = -1;
      dropdown.classList.remove('show');
    }

    function handleKey(e) {
      if (!dropdown.classList.contains('show')) { openDropdown(); return; }
      if (e.key === 'ArrowDown') {
        e.preventDefault();
        highlighted = Math.min(highlighted + 1, filtered.length - 1);
        renderOptions();
        scrollHighlighted();
      } else if (e.key === 'ArrowUp') {
        e.preventDefault();
        highlighted = Math.max(highlighted - 1, 0);
        renderOptions();
        scrollHighlighted();
      } else if (e.key === 'Enter') {
        e.preventDefault();
        if (highlighted >= 0 && filtered[highlighted]) selectOption(filtered[highlighted]);
      } else if (e.key === 'Escape') {
        dropdown.classList.remove('show');
        input.blur();
      }
    }

    function scrollHighlighted() {
      const items = dropdown.querySelectorAll('.option');
      if (items[highlighted]) items[highlighted].scrollIntoView({ block: 'nearest' });
    }


    document.getElementById('modal')?.addEventListener('click', () => {
    document.getElementById('modal').classList.remove('show');
});




  </script>
  <br> <br>


</body>
</html>