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
        <div class="relative w-full   h-40 lg:h-full lg:flex lg:flex-col justify-between  select-none">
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

            <div class="relative z-20 m-20 text-center text-white  flex flex-col  w-80 mx-auto ">
                <h2 class=" font-bold lg:-mt-10 -mt-35  text-[20px] lg:text-[30px]"> Rejoignez-nous!</h2>
                <p class="text-[18px] text-bold lg:w-80 w-70 mx-auto px-2 ">Créez votre compte personnel </p>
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
        <div class=" w-full  h-full rounded-e-lg bg-white   py-8 lg:py-6  px-5 space-y-4 lg:space-y-0 ">
            <div class="w-full lg:w-60 lg:hidden mx-auto flex flex-col items-center justify-center ">
                <div class="w-12 h-15 lg:w-20 lg:h-28  flex  items-center justify-center ">
                    <img src="image/Ecole221.png" alt="Ecole 221" class="w-full h-full lg:w-20 lg:h-25 object-cover object-center">
                </div>
            </div>
            <!-- TITRE FORMULAIRE -->
            <div class="text-center ">

                <h2 class="font-bold text-2xl text-[#DD3333]">
                    Créer votre compte
                </h2>

                <p class="text-sm text-gray-600 px-3">
                    Inscrivez-vous pour simplifier la gestion de votre établissement scolaire
                </p>

            </div>

            <!-- FORMULAIRE -->

            <form class="mt-3 w-full max-w-sm mx-auto">

                <!-- NOM COMPLET -->
                <label class="text-sm font-bold">
                    Nom complet
                </label>
                <div class="relative mt-1">
                    <i class="fa-solid fa-user absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>

                    <input type="text" placeholder="Votre nom complet"
                        class="p-1 pl-10 text-sm  w-full  rounded-lg border-1 border-black-50">
                </div>

                <!-- EMAIL -->

                <div class="mt-2">
                    <label class=" text-sm font-bold" for="text">Email</label>

                    <div class=" mt-1 relative items-center">
                        <i class="fa-solid fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input class="p-1 pl-10 text-sm  w-full  rounded-lg border-1 border-black-50 " type="email"
                            placeholder="exemple@entreprise.com ">
                    </div>
                </div>

                <!-- MOT DE PASSE -->

                <div class=" mt-2 relative items-center ">
                    <label class=" font-bold text-sm " for="">Mot de passe</label> <br>
                    <i class=" mt-1 fa-solid fa-lock absolute left-4 top-[40px] -translate-y-1/2 text-gray-400"></i>
                    <input class=" mt-1 text-sm w-full p-1 pl-10 rounded-lg border-1 border-black-50" type="password "
                        placeholder="Entrer votre mot de passe">

                </div>

                <!-- CONFIRMATION MOT DE PASSE -->

                <div class=" mt-2 relative items-center ">
                    <label class=" font-bold text-sm " for="">Confirmer votre mot de passe</label> <br>
                    <i class=" mt-1 fa-solid fa-lock absolute left-4 top-[40px] -translate-y-1/2 text-gray-400"></i>
                    <input class=" mt-1 text-sm w-full p-1 pl-10 rounded-lg border-1 border-black-50" type="password "
                        placeholder="******">

                </div>

                <!-- CONDITIONS -->

                <div class="mt-2 flex items-start gap-2 text-xs">

                    <input type="checkbox" class="mt-1 accent-[#DD3333]">
                    <p>
                        J'accepte les <span class="text-[#DD3333]">conditions d'utilisation</span> et la
                        <span class="text-[#DD3333]">politique de confidentialité</span>
                    </p>

                </div>


                <a href="index.php">
                    <div class=" mt-4 cursor-pointer w-full text-center text-sm text-white border-2 border-[#DD3333] bg-[#DD3333] text-bold hover:bg-red-800 rounded-lg w-40 p-1">
                        Créer un compte
                    </div>
                </a>

                <div class="mt-2 flex items-center">

                    <div class="flex-1 border border-gray-300"></div>

                    <p class="text-sm mx-3 text-gray-500">Ou</p>

                    <div class="flex-1 border border-gray-300"></div>

                </div>

                <!-- COMPTE EXISTANT -->

                <div class="mt-1 flex justify-center gap-2 text-sm flex-wrap">

                    <p>Vous avez déjà un compte ?</p>
                    <a href="connexion.php" class="text-[#DD3333] cursor-pointer font-semibold">
                        Se connecter
                    </a>

                </div>

            </form>
        </div>

    </div>
</body>

</html>