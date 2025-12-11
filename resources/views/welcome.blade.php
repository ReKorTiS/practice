<!doctype html>
<html>
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @vite('resources/css/app.css')
  </head>
  <body class="p-4" x-data="{country: true}">
    <button x-on:click="!country">Countries/Users</button>
    <div x-show="country = true">
      <livewire:country.store-countries />
      <livewire:country.list-countries />      
    </div>
  <div x-show="country = false">
    <livewire:user.store-users />
    <livewire:user.list-users />    
  </div>

  </body>
</html>
