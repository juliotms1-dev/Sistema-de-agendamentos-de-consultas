<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ONeHealth login</title>
    <link href="{{asset('css/tailwind-all.min.css')}}" rel="stylesheet">
</head>
<body class="flex items-center justify-center h-screen bg-gray-200">
    
    <div class="bg-white p-8 rounded-lg shadow-md w-96">

        <div class="bg-white p-8 rounded-lg  w-96 ">
            <div class="flex justify-center mb-4">
                <img src="profile.png" class="rounded-full" alt="" srcset="">
            </div>

        </div>
        <h2 class="text-2xl font-bold mb-6 text-center">Login</h2>


        <form action="{{route ('login-admin')}}" method="post">
            @csrf
            <div class="mb-4 relative">
                <!-- <i class="fas fa-envelope absolute left-3 top-3 text-gray-400"></i> -->
                <label for="telefone" class="block text-gray-700 text-sm font-bold mb-2">Telefone</label>
                <input type="text" name="telefone" id="" class="shadow appearance-none border rounded w-full py-2 px-3 pl-10 pr-3 text-gray-700 leading-tight focus:outline-none mb-3" placeholder="Digite seu nº de telefone">
            </div>
            
            <div class="mb-6">
                <!-- <i class="fas fa-lock absolute left-3 top-3 text-gray-400"></i> -->
                <label for="Senha" class="block text-gray-700 text-sm font-bold mb-2">Senha</label>
                <input type="password" name="senha" id="" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none" placeholder="Digite sua senha !">

            </div>

            <div class="flex items-center justify-between ">
                <button type="submit" class="bg-purple-500 hover:bg-blue-700 text-white font-bold text-2xl py-2 px-4 rounded-3xl focus:outline-none focus:shadow-outline w-full ">Login</button>
                <!-- <button class="bg-gradient-to-r from-blue-500 to-purple-600  text-white font-bold text-2xl py-2 px-4 rounded-3xl focus:outline-none focus:shadow-outline w-full ">Login</button> -->
            </div>
        </form>
    </div>


    <script src="{{asset('js/all.js')}}"></script>    
</body>
</html>