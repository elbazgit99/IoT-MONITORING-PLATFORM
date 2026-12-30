<?php 

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <title>statistics</title>
</head>
<body class="min-h-screen bg-[#09090B] font-sans text-white">
    <div class="min-h-screen bg-[#09090b] text-zinc-300 p-6">

        <div class="max-w-7xl mx-auto">

            <div class="mb-6">
                <h1 class="text-2xl font-semibold text-white">Locations Statistics</h1>
                <p class="text-sm text-zinc-500 mt-1">Overview of devices across all locations</p>
            </div>

            <div class="overflow-x-auto rounded-xl border border-zinc-800 bg-zinc-950">

                <table class="w-full text-sm text-left">

                    <thead class="text-xs uppercase text-zinc-500 border-b border-zinc-800">
                        <tr>
                            <th class="px-6 py-5 font-medium">Location</th>
                            <th class="px-6 py-5 font-medium">Total Devices</th>
                            <th class="px-6 py-5 font-medium">Online</th>
                            <th class="px-6 py-5 font-medium">Offline</th>
                            <th class="px-6 py-5 font-medium">Under Maintenance</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr class="border-b border-zinc-800/70 hover:bg-zinc-900/60 transition-colors">

                            <td class="px-6 py-5 font-medium text-white">
                                YouCode Elyousoufia
                            </td>

                            <td class="px-6 py-5 text-white font-semibold">
                                12
                            </td>

                            <td class="px-6 py-5 text-green-500 font-semibold">
                                7
                            </td>

                            <td class="px-6 py-5 text-red-500 font-semibold">
                                3
                            </td>

                            <td class="px-6 py-5 text-zinc-400 font-semibold">
                                2
                            </td>

                        </tr>
                    </tbody>

                </table>

            </div>

            <a href="read.php"
              class="inline-flex items-center mt-5 justify-center w-11 h-11 rounded-xl border border-zinc-700 bg-zinc-900 text-white text-2xl
               font-bold hover:bg-zinc-800 hover:border-zinc-600 transition-all">
                <!-- &larr; -->← 
            </a>

        </div>

    </div>
</body>
</html>