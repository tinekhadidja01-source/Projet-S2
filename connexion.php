<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        .A {
            color: #DD3333;
        }
    </style>
</head>

<body>
    <div class=" bg-[#DD3333] lg:p-0.5 overflow-hidden grid grid-cols-1 lg:grid-cols-2 w-full lg:w-200 h-full  lg:h-132 mx-auto mt-2   rounded-lg shadow-2xl">

        <!-- partie image -->
        <div class="relative w-full   h-full md:h-64 lg:h-full lg:flex lg:flex-col justify-between  select-none">
            <img src="image/E221.png"
                alt="Fond Bienvenue"
                class="absolute inset-0 w-full h-full object-cover object-center lg:rounded-l-full opacity-[0.5] z-0">

            <div class="z-10 -mt-8">
                <div class="w-40 h-40 border-3 border-white rounded-full -ml-10 flex items-center justify-center  ">
                    <div class="w-35 h-35 bg-[#DD3333] border-3 border-white rounded-full flex items-center justify-center   ">
                        <div class="w-30 h-30  border-3 border-white rounded-full flex items-center justify-center  ">
                            <div class="w-25 h-25  border-3 border-white rounded-full flex items-center justify-center  ">
                                <div class="w-20 h-20  border-3 border-white rounded-full flex items-center justify-center  ">
                                    <div class="w-15 h-15  border-3 border-white rounded-full flex items-center justify-center   ">
                                        <div class="w-10 h-10  border-3 border-white rounded-full flex items-center justify-center  ">
                                            <div class="w-5 h-5  border-3 border-white rounded-full  "></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative z-20  text-center text-white bg-white  flex flex-col  w-80 mx-auto ">
                <h2 class=" font-bold -mt-20  text-[20px] lg:text-[30px]"> Bienvenue de retour!</h2>
                <p class="text-[18px] text-bold lg:w-80 w-70 mx-auto px-2 ">Connectez-vous à votre compte </p>
            </div>
            <div class=" -mb-12  z-10 hidden lg:block">
                <div class="w-40 h-40 border-3 border-white rounded-full -ml-10 flex items-center justify-center  ">
                    <div class="w-35 h-35  border-3 border-white rounded-full flex items-center justify-center   ">
                        <div class="w-30 h-30 bg-red-800 border-3 border-white rounded-full flex items-center justify-center  ">
                            <div class="w-25 h-25  border-3 border-white rounded-full flex items-center justify-center  ">
                                <div class="w-20 h-20  border-3 border-white rounded-full flex items-center justify-center  ">
                                    <div class="w-15 h-15  border-3 border-white rounded-full flex items-center justify-center   ">
                                        <div class="w-10 h-10  border-3 border-white rounded-full flex items-center justify-center  ">
                                            <div class="w-5 h-5  border-3 border-white rounded-full  "></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- PARTIE2 FORMULAIRE -->
        <div class=" w-full  h-full rounded-e-lg bg-white   py-11 lg:py-6  px-5 space-y-5 lg:space-y-0 ">
                <div class="w-full lg:w-60 mx-auto flex flex-col items-center justify-center ">
                    <div class="w-15 h-20 lg:w-20 lg:h-28  flex  items-center justify-center ">
                        <img src="image/Ecole221.png" alt="Ecole 221" class="w-full h-full lg:w-20 lg:h-25 object-cover object-center">
                    </div>
                    <p class="mt-2 text-[14px] text-black text-bold  lg:w-60 w-60 text-center">Ecole supérieure professionnelle 221</p>
                </div>

            <form class="lg:mt-4 w-full max-w-sm mx-auto " action="">

                <label class=" text-sm font-bold" for="text">Email</label>

                <div class=" mt-1 relative items-center">
                    <i class="fa-solid fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input class="p-1 pl-10 text-sm  w-full  rounded-lg border-1 border-black-50 " type="email"
                        placeholder="exemple@entreprise.com ">
                </div>

                <div class=" mt-2 relative items-center ">
                    <label class=" font-bold text-sm " for="">Mot de passe</label> <br>
                    <i class=" mt-1 fa-solid fa-lock absolute left-4 top-[40px] -translate-y-1/2 text-gray-400"></i>
                    <input class=" mt-1 text-sm w-full p-1 pl-10 rounded-lg border-1 border-black-50" type="password "
                        placeholder="Entrer votre mot de passe">
                </div>


                <a href="index.php">
                    <div class=" mt-6 cursor-pointer w-full text-center text-sm text-white border-2 border-[#DD3333] bg-[#DD3333] text-bold hover:bg-red-800 rounded-lg w-40 p-1">
                        Se Connecter
                    </div>
                </a>


                <div class=" mt-2 w-full text-sm flex justify-between ">
                    <div class=" flex items-center space-x-1">
                        <input class="accent-[#DD3333]" type="checkbox">
                        <p>Se souvenir de moi</p>
                    </div>
                    <div class=" text-[#DD3333] ">
                        mot de passe oublié?
                    </div>
                </div>



                <div class=" mt-4 flex w-full items-center ">
                    <div class=" w-25 border border-slate-300"></div>
                    <p class=" w-50 text-center text-sm ml-2 mr-2 ">Ou continuer avec</p>
                    <div class="w-25 border border-zinc-300"></div>
                </div>


                <div class=" mt-4">

                    <button
                        class=" flex items-center justify-center gap-1 hover:bg-red-800 hover:text-white text-sm  cursor-pointer  w-full text-black border-1 rounded-lg p-2">
                        <img src="image/google.png" alt="" class="w-5 h-5 ">
                        <span>Continuez avec google</span>
                    </button>
                </div>


                <div class="  mt-3 flex justify-center gap-2 text-sm flex-wrap ">
                    <div class="text-sm">Vous n'avez pas de compte?</div>
                    <a href="inscription.php">
                        <div class="text-red-600 text-sm cursor-pointer">Inscrivrez-vous</div>
                    </a>


                </div>

            </form>
        </div>

    </div>
</body>

</html>