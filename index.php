<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>VivaFit</title>
  <meta name="description" content="VivaFit é a academia que transforma o seu corpo e mente. Planos acessíveis, ambiente moderno e treinos personalizados. Viva o seu melhor!" />
  <link rel="icon" href="data:image/svg+xml,
<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'>
  <rect width='100' height='100' rx='20' fill='%239b5de5'/>
  <text x='50%' y='65%' font-size='60' text-anchor='middle' fill='white' font-family='Inter, sans-serif'>VF</text>
</svg>">
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
  <style>
    body{font-family:'Inter',sans-serif;scroll-behavior:smooth;}
    :root{--primary:#9b5de5;--secondary:#f15bb5;--accent:#00bbf9}
  </style>
</head>
<body class="bg-gradient-to-b from-gray-50 to-white text-gray-800">
  <div id="app">
    <header class="sticky top-0 bg-white/80 backdrop-blur z-50 shadow-sm">
      <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
        <a href="#" class="flex items-center gap-3">
          <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center text-white font-bold">VF</div>
          <span class="font-extrabold text-lg text-gray-900">VivaFit</span>
        </a>
        <nav class="hidden md:flex gap-6 text-sm font-medium" style="align-items: center">
          <a href="#sobre" class="hover:text-purple-600">Sobre</a>
          <a href="#planos" class="hover:text-purple-600">Planos</a>
          <a href="#galeria" class="hover:text-purple-600">Galeria</a>
          <a href="#contato" class="hover:text-purple-600">Contato</a>
          <a href="#planos" class="px-4 py-2 bg-gradient-to-r from-purple-600 to-pink-500 text-white rounded-lg shadow-md">Matricule-se</a>
        </nav>
        <button @click="mobile=!mobile" class="md:hidden p-2 rounded-lg ring-1 ring-gray-200">
          <svg v-if="!mobile" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
          <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
        </button>
      </div>
      <div v-show="mobile" class="md:hidden px-6 pb-6">
        <nav class="flex flex-col gap-3">
          <a href="#sobre">Sobre</a>
          <a href="#planos">Planos</a>
          <a href="#galeria">Galeria</a>
          <a href="#contato">Contato</a>
          <a href="#planos" class="bg-gradient-to-r from-purple-600 to-pink-500 text-white px-4 py-2 rounded-lg">Matricule-se</a>
        </nav>
      </div>
    </header>

    <section class="relative overflow-hidden">
      <img src="https://images.unsplash.com/photo-1558611848-73f7eb4001a1?auto=format&fit=crop&w=1400&q=80" class="w-full h-[80vh] object-cover" alt="Academia VivaFit">
      <div class="absolute inset-0 bg-gradient-to-r from-black/70 to-transparent flex items-center">
        <div class="max-w-6xl mx-auto px-6">
          <h1 class="text-4xl md:text-6xl font-extrabold text-white leading-tight">Transforme seu corpo. <br>Viva seu melhor com a <span class="text-pink-400">VivaFit</span>.</h1>
          <p class="mt-4 text-gray-200 max-w-lg">Treinos personalizados, ambiente inspirador e uma equipe dedicada ao seu bem-estar físico e mental.</p>
          <button @click="openForm('Plano Viva')" class="mt-6 px-8 py-3 bg-gradient-to-r from-pink-500 to-purple-600 text-white font-semibold rounded-lg shadow-lg">Comece hoje</button>
        </div>
      </div>
    </section>

    <section id="sobre" class="max-w-6xl mx-auto px-6 py-20 grid md:grid-cols-2 gap-10 items-center">
      <img src="https://plus.unsplash.com/premium_photo-1733328015522-c497d190f74b?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=870" alt="Treino VivaFit" class="rounded-2xl shadow-lg">
      <div>
        <h2 class="text-3xl font-extrabold text-gray-900 mb-4">Mais que uma academia, um estilo de vida</h2>
        <p class="text-gray-600 leading-relaxed">A VivaFit é o espaço perfeito para quem busca performance e qualidade de vida. Nossos treinos são pensados para atender todos os níveis, com acompanhamento profissional e ambiente motivador.</p>
        <ul class="mt-4 space-y-2 text-gray-700">
          <li>Treinamento personalizado</li>
          <li>Aulas coletivas de alta energia</li>
          <li>Espaço de relaxamento e recuperação</li>
        </ul>
      </div>
    </section>

    <section id="planos" class="bg-gradient-to-b from-purple-50 to-white py-20">
      <div class="max-w-6xl mx-auto px-6 text-center">
        <h2 class="text-3xl font-extrabold mb-8">Escolha seu plano</h2>
        <div class="grid md:grid-cols-3 gap-6">
          <div class="bg-white p-6 rounded-2xl shadow-md">
            <h3 class="font-bold text-lg text-purple-600">Plano Essencial</h3>
            <p class="text-3xl font-extrabold mt-2">R$99<span class="text-base text-gray-500">/mês</span></p>
            <ul class="mt-4 text-gray-600 text-sm space-y-2">
              <li>Acesso livre das 6h às 22h</li>
              <li>Treinos personalizados</li>
              <li>Avaliação física mensal</li>
            </ul>
            <button @click="openForm('Essencial')" class="mt-6 w-full px-4 py-3 rounded-lg bg-gradient-to-r from-purple-600 to-pink-500 text-white font-semibold">Matricule-se</button>
          </div>

          <div class="bg-gradient-to-br from-purple-600 to-pink-500 text-white p-6 rounded-2xl shadow-lg transform scale-105">
            <h3 class="font-bold text-lg">Plano Performance</h3>
            <p class="text-3xl font-extrabold mt-2">R$159<span class="text-base text-purple-100">/mês</span></p>
            <ul class="mt-4 text-sm space-y-2">
              <li>Acesso total 24h</li>
              <li>Personal trainer 2x por semana</li>
              <li>Suplemento mensal incluso</li>
            </ul>
            <button @click="openForm('Performance')" class="mt-6 w-full px-4 py-3 rounded-lg bg-white text-purple-700 font-semibold">Matricule-se</button>
          </div>

          <div class="bg-white p-6 rounded-2xl shadow-md">
            <h3 class="font-bold text-lg text-purple-600">Plano Elite</h3>
            <p class="text-3xl font-extrabold mt-2">R$229<span class="text-base text-gray-500">/mês</span></p>
            <ul class="mt-4 text-gray-600 text-sm space-y-2">
              <li>Personal exclusivo</li>
              <li>Nutricionista e acompanhamento físico</li>
              <li>Acesso VIP e estacionamento</li>
            </ul>
            <button @click="openForm('Elite')" class="mt-6 w-full px-4 py-3 rounded-lg bg-gradient-to-r from-purple-600 to-pink-500 text-white font-semibold">Matricule-se</button>
          </div>
        </div>
      </div>
    </section>

    <section id="galeria" class="max-w-6xl mx-auto px-6 py-20">
      <h2 class="text-3xl font-extrabold text-center mb-8">Nosso espaço</h2>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <img src="https://images.unsplash.com/photo-1579758629938-03607ccdbaba?auto=format&fit=crop&w=800&q=80" class="rounded-xl shadow-md" />
        <img src="https://images.unsplash.com/photo-1581009146145-b5ef050c2e1e?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1470" class="rounded-xl shadow-md" />
        <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=870" class="rounded-xl shadow-md" />
        <img src="https://images.unsplash.com/photo-1605296867304-46d5465a13f1?auto=format&fit=crop&w=800&q=80" class="rounded-xl shadow-md" />
      </div>
    </section>

    <section id="contato" class="bg-gray-100 py-20">
      <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-10 items-center">
        <div>
          <h2 class="text-3xl font-extrabold mb-4">Fale conosco</h2>
          <p class="text-gray-600">Quer conhecer mais sobre nossos planos e benefícios? Envie uma mensagem e venha fazer parte da VivaFit!</p>
          <ul class="mt-4 text-sm text-gray-700 space-y-2">
            <li>Av. Energia Vital, 123 — São Paulo/SP</li>
            <li>(11) 99999-8888</li>
            <li>contato@vivafit.com.br</li>
          </ul>
        </div>
        <form @submit.prevent="submitContact" class="bg-white rounded-2xl shadow p-6 space-y-4">
          <input v-model="contact.name" placeholder="Seu nome" class="w-full border rounded-lg px-3 py-2" required />
          <input v-model="contact.email" type="email" placeholder="Seu e-mail" class="w-full border rounded-lg px-3 py-2" required />
          <textarea v-model="contact.message" rows="4" placeholder="Sua mensagem" class="w-full border rounded-lg px-3 py-2"></textarea>
          <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-pink-500 text-white py-3 rounded-lg font-semibold">Enviar</button>
        </form>
      </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-white py-8">
      <div class="max-w-6xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center text-sm text-gray-500">
        <p>© 2025 VivaFit · Todos os direitos reservados</p>
        <div class="flex gap-4 mt-3 md:mt-0">
          <a href="#">Instagram</a>
          <a href="#">Facebook</a>
          <a href="#">Termos</a>
        </div>
      </div>
    </footer>

    <!-- MODAL -->
    <div v-if="showForm" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
      <div class="bg-white rounded-2xl p-6 w-11/12 md:w-1/3 shadow-lg">
        <h4 class="font-bold text-xl mb-2">Inscrição: {{ selected }}</h4>
        <p class="text-sm text-gray-500 mb-4">Preencha seus dados e entraremos em contato.</p>
        <form @submit.prevent="submitForm" class="space-y-4">
          <input v-model="form.name" placeholder="Nome" class="w-full border rounded-lg px-3 py-2" required />
          <input v-model="form.email" type="email" placeholder="Email" class="w-full border rounded-lg px-3 py-2" required />
          <input v-model="form.phone" placeholder="Telefone" class="w-full border rounded-lg px-3 py-2" />
          <div class="flex gap-3">
            <button type="submit" class="flex-1 px-4 py-3 rounded-lg bg-gradient-to-r from-purple-600 to-pink-500 text-white">Confirmar</button>
            <button type="button" @click="showForm=false" class="px-4 py-3 rounded-lg border">Cancelar</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://unpkg.com/vue@3/dist/vue.global.prod.js"></script>
  <script>
    const { createApp } = Vue;
    createApp({
      data(){return{mobile:false,showForm:false,selected:'',form:{name:'',email:'',phone:''},contact:{name:'',email:'',message:''}}},
      methods:{
        openForm(p){this.selected=p;this.showForm=true},
        submitForm(){alert(`Inscrição recebida no plano ${this.selected}!`);this.showForm=false;this.form={name:'',email:'',phone:''}},
        submitContact(){alert(`Mensagem enviada, ${this.contact.name}!`);this.contact={name:'',email:'',message:''}}
      }
    }).mount('#app');
  </script>
</body>

</html>
