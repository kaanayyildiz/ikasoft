@extends('layouts.app')

@section('title', 'ikasoft - Özel Yazılım Çözümleri | Web ve Mobil Uygulama Geliştirme')
@section('meta_description', 'Web ve bulut tabanlı yazılım projelerinizi uçtan uca tasarlıyor, geliştiriyor ve ölçekliyoruz. Laravel, PHP, JavaScript ve modern frontend framework\'leri ile özel yazılım çözümleri. 10+ yıl deneyim.')
@section('meta_keywords', 'yazılım geliştirme, web tasarım, mobil uygulama, Laravel, PHP, JavaScript, React, Vue.js, özel yazılım, yazılım ajansı, dijital dönüşüm, SaaS, e-ticaret, web uygulaması, bulut yazılım')
@section('og_title', 'ikasoft - Özel Yazılım Çözümleri')
@section('og_description', 'Web ve bulut tabanlı yazılım projelerinizi uçtan uca tasarlıyor, geliştiriyor ve ölçekliyoruz. Laravel, PHP, JavaScript ile özel yazılım çözümleri.')
@section('og_image', asset('images/ikasoft.png'))
@section('twitter_title', 'ikasoft - Özel Yazılım Çözümleri')
@section('twitter_description', 'Web ve bulut tabanlı yazılım projelerinizi uçtan uca tasarlıyor, geliştiriyor ve ölçekliyoruz.')

@section('structured_data')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "ikasoft",
  "url": "{{ url('/') }}",
  "logo": "{{ asset('ikasoft.svg') }}",
  "description": "Web ve bulut tabanlı yazılım projelerinizi uçtan uca tasarlıyor, geliştiriyor ve ölçekliyoruz.",
  "address": {
    "@type": "PostalAddress",
    "addressCountry": "TR"
  },
  "contactPoint": {
    "@type": "ContactPoint",
    "email": "info@ikasoft.com.tr",
    "contactType": "customer service"
  },
  "sameAs": []
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "name": "ikasoft",
  "url": "{{ url('/') }}",
  "description": "Özel yazılım çözümleri, web ve mobil uygulama geliştirme hizmetleri",
  "potentialAction": {
    "@type": "SearchAction",
    "target": "{{ url('/') }}?search={search_term_string}",
    "query-input": "required name=search_term_string"
  }
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "serviceType": "Yazılım Geliştirme",
  "provider": {
    "@type": "Organization",
    "name": "ikasoft"
  },
  "areaServed": "TR",
  "description": "Web ve bulut tabanlı yazılım projeleri, mobil uygulama geliştirme, e-ticaret çözümleri",
  "hasOfferCatalog": {
    "@type": "OfferCatalog",
    "name": "Yazılım Geliştirme Hizmetleri",
    "itemListElement": [
      {
        "@type": "Offer",
        "itemOffered": {
          "@type": "Service",
          "name": "Web Uygulama Geliştirme",
          "description": "Laravel, PHP, JavaScript ile modern web uygulamaları"
        }
      },
      {
        "@type": "Offer",
        "itemOffered": {
          "@type": "Service",
          "name": "Mobil Uygulama Geliştirme",
          "description": "iOS ve Android platformları için native ve cross-platform uygulamalar"
        }
      },
      {
        "@type": "Offer",
        "itemOffered": {
          "@type": "Service",
          "name": "E-Ticaret Çözümleri",
          "description": "Modern e-ticaret platformları ve ödeme entegrasyonları"
        }
      }
    ]
  }
}
</script>
@endsection

@section('content')

<!-- Hero Section -->
<section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden bg-white dark:bg-brand-black transition-colors duration-300">
    <div class="absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-blue-100 via-slate-50 to-slate-50 dark:from-brand-surface dark:via-brand-black dark:to-brand-black opacity-70 dark:opacity-40"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <div class="inline-flex items-center px-3 py-1 rounded-full bg-blue-50 dark:bg-brand-neon/10 text-blue-600 dark:text-brand-neon text-sm font-medium mb-6 border border-transparent dark:border-brand-neon/20">
                    <span class="flex h-2 w-2 rounded-full bg-blue-600 dark:bg-brand-neon mr-2 animate-pulse"></span>
                    Yeni Nesil Yazılım Ajansı
                </div>
                <h1 class="text-4xl lg:text-6xl font-bold text-slate-900 dark:text-white leading-tight mb-6">
                    İşinizi Büyüten <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-brand-neon dark:to-brand-cyan">Özel Yazılım Çözümleri</span>
                </h1>
                <p class="text-lg text-slate-600 dark:text-brand-muted mb-8 leading-relaxed max-w-lg">
                    Web ve bulut tabanlı yazılım projelerinizi uçtan uca tasarlıyor, geliştiriyor ve ölçekliyoruz. Dijital dönüşümünüzü hızlandırın.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 mb-10">
                    <a href="#contact" class="inline-flex justify-center items-center px-8 py-4 rounded-full bg-blue-600 dark:bg-brand-neon text-white dark:text-brand-black font-semibold dark:font-bold hover:bg-blue-700 dark:hover:bg-brand-neon/90 transition shadow-lg shadow-blue-600/20 dark:shadow-brand-neon/20 hover:shadow-blue-600/40 dark:hover:shadow-brand-neon/40 transform hover:-translate-y-1">
                        Teklif Al
                    </a>
                    <a href="#projects" class="inline-flex justify-center items-center px-8 py-4 rounded-full bg-white dark:bg-transparent text-slate-700 dark:text-white border border-slate-200 dark:border-white/20 font-semibold hover:bg-slate-50 dark:hover:bg-white/5 hover:border-slate-300 dark:hover:border-white/40 transition">
                        Projelerimizi İncele
                    </a>
                </div>
                <p class="text-sm text-slate-500 dark:text-brand-muted flex items-center">
                    <svg class="w-5 h-5 text-green-500 dark:text-brand-neon mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Start-up’lardan kurumsal firmalara, 50+ projede deneyim
                </p>
            </div>
            <div class="relative lg:ml-10">
                <!-- Main Container with 3D effect -->
                <div class="relative w-full aspect-square md:aspect-[4/3] perspective-1000">
                    
                    <!-- Background: Abstract Gradient Blob -->
                    <div class="absolute -top-10 -right-10 w-72 h-72 bg-blue-500/30 dark:bg-brand-neon/20 rounded-full blur-3xl animate-pulse"></div>
                    <div class="absolute -bottom-10 -left-10 w-72 h-72 bg-purple-500/30 dark:bg-brand-cyan/20 rounded-full blur-3xl animate-pulse delay-1000"></div>

                    <!-- Layer 1: The Code (Foundation) -->
                    <div class="absolute top-0 right-0 w-3/4 h-3/4 bg-slate-900 rounded-xl shadow-2xl border border-slate-800 transform rotate-3 hover:rotate-0 transition duration-500 z-10 overflow-hidden">
                        <!-- Window Controls -->
                        <div class="flex items-center gap-2 px-4 py-3 border-b border-slate-800 bg-slate-900/50">
                            <div class="w-3 h-3 rounded-full bg-red-500"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                            <div class="w-3 h-3 rounded-full bg-green-500"></div>
                            <div class="ml-4 text-xs text-slate-500 font-mono">AppController.php</div>
                        </div>
                        <!-- Code Content -->
                        <div class="p-4 font-mono text-xs md:text-sm leading-relaxed text-slate-300">
                            <div class="flex"><span class="text-purple-400 w-8">class</span> <span class="text-yellow-300">Solution</span> <span class="text-purple-400">extends</span> <span class="text-yellow-300">Base</span> {</div>
                            <div class="flex pl-4"><span class="text-purple-400">public function</span> <span class="text-blue-400">optimize</span>() {</div>
                            <div class="flex pl-8"><span class="text-slate-400">// Scaling infrastructure...</span></div>
                            <div class="flex pl-8"><span class="text-purple-400">return</span> <span class="text-green-400">new</span> <span class="text-yellow-300">Growth</span>([</div>
                            <div class="flex pl-12"><span class="text-cyan-400">'speed'</span> => <span class="text-orange-400">'max'</span>,</div>
                            <div class="flex pl-12"><span class="text-cyan-400">'security'</span> => <span class="text-blue-400">true</span>,</div>
                            <div class="flex pl-8">]);</div>
                            <div class="flex pl-4">}</div>
                            <div class="flex">}</div>
                        </div>
                    </div>

                    <!-- Layer 2: The Product (Result) -->
                    <div class="absolute bottom-0 left-0 w-3/4 h-3/4 bg-white dark:bg-brand-surface rounded-xl shadow-2xl border border-slate-100 dark:border-white/10 transform -rotate-2 hover:rotate-0 transition duration-500 z-20 flex flex-col overflow-hidden">
                        <!-- Header -->
                        <div class="px-6 py-4 border-b border-slate-100 dark:border-white/5 flex justify-between items-center bg-slate-50 dark:bg-black/20">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-blue-600 dark:bg-brand-neon flex items-center justify-center text-white dark:text-brand-black font-bold">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                </div>
                                <div>
                                    <div class="h-2 w-20 bg-slate-200 dark:bg-white/20 rounded mb-1"></div>
                                    <div class="h-1.5 w-12 bg-slate-100 dark:bg-white/10 rounded"></div>
                                </div>
                            </div>
                            <div class="flex gap-1">
                                <div class="w-2 h-2 rounded-full bg-slate-200 dark:bg-white/20"></div>
                                <div class="w-2 h-2 rounded-full bg-slate-200 dark:bg-white/20"></div>
                            </div>
                        </div>
                        <!-- Body -->
                        <div class="p-6 flex-1 flex flex-col justify-center">
                            <!-- Chart Area -->
                            <div class="flex items-end justify-between h-24 gap-2 mb-6">
                                <div class="w-full bg-blue-100 dark:bg-brand-neon/10 rounded-t-sm h-[40%] relative group">
                                    <div class="absolute -top-6 left-1/2 -translate-x-1/2 text-xs font-bold text-blue-600 dark:text-brand-neon opacity-0 group-hover:opacity-100 transition">+40%</div>
                                </div>
                                <div class="w-full bg-blue-200 dark:bg-brand-neon/20 rounded-t-sm h-[60%] relative group">
                                     <div class="absolute -top-6 left-1/2 -translate-x-1/2 text-xs font-bold text-blue-600 dark:text-brand-neon opacity-0 group-hover:opacity-100 transition">+60%</div>
                                </div>
                                <div class="w-full bg-blue-300 dark:bg-brand-neon/30 rounded-t-sm h-[50%] relative group"></div>
                                <div class="w-full bg-blue-400 dark:bg-brand-neon/40 rounded-t-sm h-[80%] relative group">
                                     <div class="absolute -top-6 left-1/2 -translate-x-1/2 text-xs font-bold text-blue-600 dark:text-brand-neon opacity-0 group-hover:opacity-100 transition">+80%</div>
                                </div>
                                <div class="w-full bg-blue-600 dark:bg-brand-neon rounded-t-sm h-[95%] relative group shadow-[0_0_15px_rgba(0,230,118,0.5)]">
                                     <div class="absolute -top-8 left-1/2 -translate-x-1/2 px-2 py-1 bg-black text-white text-[10px] rounded opacity-100 transform -translate-y-1">🚀 2.5x</div>
                                </div>
                            </div>
                            <!-- Stats -->
                            <div class="grid grid-cols-2 gap-4">
                                <div class="p-3 rounded-lg bg-slate-50 dark:bg-white/5">
                                    <div class="h-1.5 w-8 bg-slate-200 dark:bg-white/20 rounded mb-2"></div>
                                    <div class="h-3 w-16 bg-slate-300 dark:bg-white/40 rounded"></div>
                                </div>
                                <div class="p-3 rounded-lg bg-slate-50 dark:bg-white/5">
                                    <div class="h-1.5 w-8 bg-slate-200 dark:bg-white/20 rounded mb-2"></div>
                                    <div class="h-3 w-16 bg-slate-300 dark:bg-white/40 rounded"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Floating Elements -->
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-30">
                         <div class="w-16 h-16 bg-white dark:bg-black rounded-full shadow-xl border-4 border-blue-50 dark:border-brand-surface flex items-center justify-center animate-pulse">
                            <svg class="w-8 h-8 text-blue-600 dark:text-brand-neon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                         </div>
                    </div>

                    <div class="absolute -top-4 left-10 bg-white dark:bg-brand-surface px-4 py-2 rounded-lg shadow-lg border border-slate-100 dark:border-brand-neon/30 text-xs font-bold text-slate-700 dark:text-brand-neon animate-bounce-slow z-30">
                        ⚡ Hızlı Entegrasyon
                    </div>
                    
                    <div class="absolute bottom-10 -right-4 bg-white dark:bg-brand-surface px-4 py-2 rounded-lg shadow-lg border border-slate-100 dark:border-brand-cyan/30 text-xs font-bold text-slate-700 dark:text-brand-cyan animate-bounce-slow delay-700 z-30">
                        🛡️ %100 Güvenli
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section id="services" class="py-20 bg-white dark:bg-brand-black transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">Neler Yapıyoruz?</h2>
            <p class="text-lg text-slate-600 dark:text-brand-muted">İhtiyaçlarınıza özel, ölçeklenebilir ve modern teknoloji çözümleri sunuyoruz.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Service 1 -->
            <div class="p-8 rounded-2xl bg-slate-50 dark:bg-brand-surface border border-slate-100 dark:border-white/5 hover:shadow-xl dark:hover:border-brand-neon/30 dark:hover:shadow-brand-neon/5 hover:-translate-y-1 transition duration-300 group">
                <div class="w-12 h-12 bg-blue-100 dark:bg-brand-neon/10 rounded-xl flex items-center justify-center text-blue-600 dark:text-brand-neon mb-6 group-hover:bg-blue-600 dark:group-hover:bg-brand-neon group-hover:text-white dark:group-hover:text-brand-black transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Özel Web Yazılım</h3>
                <p class="text-slate-600 dark:text-brand-muted leading-relaxed">İş süreçlerinize tam uyumlu, hızlı ve güvenli web tabanlı yönetim panelleri ve uygulamalar.</p>
            </div>

            <!-- Service 2 -->
            <div class="p-8 rounded-2xl bg-slate-50 dark:bg-brand-surface border border-slate-100 dark:border-white/5 hover:shadow-xl dark:hover:border-brand-neon/30 dark:hover:shadow-brand-neon/5 hover:-translate-y-1 transition duration-300 group">
                <div class="w-12 h-12 bg-indigo-100 dark:bg-brand-neon/10 rounded-xl flex items-center justify-center text-indigo-600 dark:text-brand-neon mb-6 group-hover:bg-indigo-600 dark:group-hover:bg-brand-neon group-hover:text-white dark:group-hover:text-brand-black transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">SaaS & Ürün Geliştirme</h3>
                <p class="text-slate-600 dark:text-brand-muted leading-relaxed">Fikrinizi ürüne dönüştürüyoruz. MVP'den ölçeklenebilir SaaS platformlarına kadar uçtan uca destek.</p>
            </div>

            <!-- Service 3 -->
            <div class="p-8 rounded-2xl bg-slate-50 dark:bg-brand-surface border border-slate-100 dark:border-white/5 hover:shadow-xl dark:hover:border-brand-neon/30 dark:hover:shadow-brand-neon/5 hover:-translate-y-1 transition duration-300 group">
                <div class="w-12 h-12 bg-purple-100 dark:bg-brand-neon/10 rounded-xl flex items-center justify-center text-purple-600 dark:text-brand-neon mb-6 group-hover:bg-purple-600 dark:group-hover:bg-brand-neon group-hover:text-white dark:group-hover:text-brand-black transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Mobil Uygulama Geliştirme</h3>
                <p class="text-slate-600 dark:text-brand-muted leading-relaxed">iOS ve Android platformları için yüksek performanslı, kullanıcı dostu native ve cross-platform mobil uygulamalar.</p>
            </div>



            <!-- Service 4 -->
            <div class="p-8 rounded-2xl bg-slate-50 dark:bg-brand-surface border border-slate-100 dark:border-white/5 hover:shadow-xl dark:hover:border-brand-neon/30 dark:hover:shadow-brand-neon/5 hover:-translate-y-1 transition duration-300 group">
                <div class="w-12 h-12 bg-teal-100 dark:bg-brand-neon/10 rounded-xl flex items-center justify-center text-teal-600 dark:text-brand-neon mb-6 group-hover:bg-teal-600 dark:group-hover:bg-brand-neon group-hover:text-white dark:group-hover:text-brand-black transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Entegrasyon & API</h3>
                <p class="text-slate-600 dark:text-brand-muted leading-relaxed">ERP, CRM, ödeme sistemleri ve 3. parti servislerle sorunsuz entegrasyonlar ve API geliştirme.</p>
            </div>
        </div>
    </div>
</section>

<!-- Projects Section -->
<section id="projects" class="py-20 bg-slate-50 dark:bg-brand-black transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-12">
            <div class="max-w-2xl">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">Tamamladığımız Projelerden Bazıları</h2>
                <p class="text-lg text-slate-600 dark:text-brand-muted">Farklı sektörlerdeki müşterilerimiz için geliştirdiğimiz başarı hikayeleri.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Project 1 - Dampf Profis -->
            <div class="group bg-white dark:bg-brand-surface rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300 border border-slate-100 dark:border-white/5 hover:border-slate-200 dark:hover:border-brand-neon/30">
                <div class="h-48 bg-slate-200 dark:bg-brand-black relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 dark:from-black/80 to-transparent z-10"></div>
                    <img src="{{ asset('images/dampfprofis-thumbnail.png') }}" alt="Dampf Profis" class="w-full h-full object-cover">
                </div>
                <div class="p-6">
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="px-3 py-1 rounded-full bg-blue-50 dark:bg-blue-500/10 text-blue-600 dark:text-blue-500 text-xs font-semibold">Otomotiv</span>
                        <span class="px-3 py-1 rounded-full bg-slate-100 dark:bg-white/5 text-slate-600 dark:text-brand-muted text-xs font-semibold">E-Ticaret</span>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2 group-hover:text-blue-600 dark:group-hover:text-brand-neon transition">Dampf Profis</h3>
                    <p class="text-slate-600 dark:text-brand-muted text-sm mb-4">Avusturya'da profesyonel araba yıkama hizmetleri için çok dilli web sitesi ve randevu sistemi.</p>
                    <a href="https://dampfprofis.at/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center text-sm font-medium text-blue-600 dark:text-brand-neon hover:text-blue-700 dark:hover:text-brand-neon/80">Detayları İncele &rarr;</a>
                </div>
            </div>

            <!-- Project 2 - Lali Ruh -->
            <div class="group bg-white dark:bg-brand-surface rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300 border border-slate-100 dark:border-white/5 hover:border-slate-200 dark:hover:border-brand-neon/30">
                <div class="h-48 bg-slate-200 dark:bg-brand-black relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 dark:from-black/80 to-transparent z-10"></div>
                    <img src="{{ asset('images/laliruh-thumbnail.png') }}" alt="Lali Ruh" class="w-full h-full object-cover">
                </div>
                <div class="p-6">
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="px-3 py-1 rounded-full bg-pink-50 dark:bg-pink-500/10 text-pink-600 dark:text-pink-500 text-xs font-semibold">Sanat</span>
                        <span class="px-3 py-1 rounded-full bg-slate-100 dark:bg-white/5 text-slate-600 dark:text-brand-muted text-xs font-semibold">E-Ticaret</span>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2 group-hover:text-blue-600 dark:group-hover:text-brand-neon transition">Lali Ruh</h3>
                    <p class="text-slate-600 dark:text-brand-muted text-sm mb-4">Başakşehir'de çerçeve ve tablo atölyesi için özel tasarım e-ticaret platformu ve fiyat hesaplayıcı sistemi.</p>
                    <a href="https://laliruh.com.tr/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center text-sm font-medium text-blue-600 dark:text-brand-neon hover:text-blue-700 dark:hover:text-brand-neon/80">Detayları İncele &rarr;</a>
                </div>
            </div>

            <!-- Project 3 - Altay Havuz -->
            <div class="group bg-white dark:bg-brand-surface rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300 border border-slate-100 dark:border-white/5 hover:border-slate-200 dark:hover:border-brand-neon/30">
                <div class="h-48 bg-slate-200 dark:bg-brand-black relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 dark:from-black/80 to-transparent z-10"></div>
                    <img src="{{ asset('images/altayhavuz-thumbnail.png') }}" alt="Altay Havuz" class="w-full h-full object-cover">
                </div>
                <div class="p-6">
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="px-3 py-1 rounded-full bg-cyan-50 dark:bg-cyan-500/10 text-cyan-600 dark:text-cyan-500 text-xs font-semibold">Havuz</span>
                        <span class="px-3 py-1 rounded-full bg-slate-100 dark:bg-white/5 text-slate-600 dark:text-brand-muted text-xs font-semibold">Web</span>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2 group-hover:text-blue-600 dark:group-hover:text-brand-neon transition">Altay Havuz</h3>
                    <p class="text-slate-600 dark:text-brand-muted text-sm mb-4">Havuz bakım, onarım ve yenileme hizmetleri için modern web sitesi ve talep yönetim sistemi.</p>
                    <a href="https://www.altayhavuz.com/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center text-sm font-medium text-blue-600 dark:text-brand-neon hover:text-blue-700 dark:hover:text-brand-neon/80">Detayları İncele &rarr;</a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Process Section -->
<section id="process" class="py-20 bg-white dark:bg-brand-black transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">Nasıl Çalışıyoruz?</h2>
            <p class="text-lg text-slate-600 dark:text-brand-muted">Şeffaf ve çevik geliştirme sürecimizle projenizi zamanında ve eksiksiz teslim ediyoruz.</p>
        </div>

        <div class="relative">
            <!-- Connecting Line (Desktop) -->
            <div class="hidden md:block absolute top-1/2 left-0 w-full h-0.5 bg-slate-100 dark:bg-white/10 -translate-y-1/2 z-0"></div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative z-10">
                <!-- Step 1 -->
                <div class="bg-white dark:bg-brand-surface p-6 text-center group rounded-xl border border-slate-100 dark:border-white/5 hover:border-slate-200 dark:hover:border-brand-neon/30 transition duration-300">
                    <div class="w-16 h-16 mx-auto bg-blue-50 dark:bg-brand-neon/10 rounded-full flex items-center justify-center text-blue-600 dark:text-brand-neon font-bold text-xl mb-6 border-4 border-white dark:border-brand-surface shadow-sm group-hover:scale-110 transition duration-300 group-hover:bg-blue-600 dark:group-hover:bg-brand-neon group-hover:text-white dark:group-hover:text-brand-black">1</div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">İhtiyaç Analizi</h3>
                    <p class="text-sm text-slate-600 dark:text-brand-muted">Hedeflerinizi dinliyor, gereksinimleri belirliyor ve yol haritasını çiziyoruz.</p>
                </div>

                <!-- Step 2 -->
                <div class="bg-white dark:bg-brand-surface p-6 text-center group rounded-xl border border-slate-100 dark:border-white/5 hover:border-slate-200 dark:hover:border-brand-neon/30 transition duration-300">
                    <div class="w-16 h-16 mx-auto bg-blue-50 dark:bg-brand-neon/10 rounded-full flex items-center justify-center text-blue-600 dark:text-brand-neon font-bold text-xl mb-6 border-4 border-white dark:border-brand-surface shadow-sm group-hover:scale-110 transition duration-300 group-hover:bg-blue-600 dark:group-hover:bg-brand-neon group-hover:text-white dark:group-hover:text-brand-black">2</div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Tasarım & Mimari</h3>
                    <p class="text-sm text-slate-600 dark:text-brand-muted">Kullanıcı dostu arayüzler tasarlıyor ve sağlam bir yazılım mimarisi kuruyoruz.</p>
                </div>

                <!-- Step 3 -->
                <div class="bg-white dark:bg-brand-surface p-6 text-center group rounded-xl border border-slate-100 dark:border-white/5 hover:border-slate-200 dark:hover:border-brand-neon/30 transition duration-300">
                    <div class="w-16 h-16 mx-auto bg-blue-50 dark:bg-brand-neon/10 rounded-full flex items-center justify-center text-blue-600 dark:text-brand-neon font-bold text-xl mb-6 border-4 border-white dark:border-brand-surface shadow-sm group-hover:scale-110 transition duration-300 group-hover:bg-blue-600 dark:group-hover:bg-brand-neon group-hover:text-white dark:group-hover:text-brand-black">3</div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Geliştirme & Test</h3>
                    <p class="text-sm text-slate-600 dark:text-brand-muted">Kodluyor, entegre ediyor ve titizlikle test ederek hatasız bir ürün çıkarıyoruz.</p>
                </div>

                <!-- Step 4 -->
                <div class="bg-white dark:bg-brand-surface p-6 text-center group rounded-xl border border-slate-100 dark:border-white/5 hover:border-slate-200 dark:hover:border-brand-neon/30 transition duration-300">
                    <div class="w-16 h-16 mx-auto bg-blue-50 dark:bg-brand-neon/10 rounded-full flex items-center justify-center text-blue-600 dark:text-brand-neon font-bold text-xl mb-6 border-4 border-white dark:border-brand-surface shadow-sm group-hover:scale-110 transition duration-300 group-hover:bg-blue-600 dark:group-hover:bg-brand-neon group-hover:text-white dark:group-hover:text-brand-black">4</div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Canlı & Destek</h3>
                    <p class="text-sm text-slate-600 dark:text-brand-muted">Projeyi yayınlıyor, bakım ve destek hizmetleriyle yanınızda olmaya devam ediyoruz.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="py-20 bg-slate-50 dark:bg-brand-surface transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="order-2 lg:order-1">
                <div class="relative rounded-2xl overflow-hidden shadow-xl border border-transparent dark:border-white/5">
                    <div class="aspect-video bg-slate-200 dark:bg-brand-black flex items-center justify-center">
                        <!-- Logo -->
                        <img src="{{ asset('ikasoft.svg') }}" alt="ikasoft Logo" class="w-64 h-64 object-contain">
                    </div>
                </div>
            </div>
            <div class="order-1 lg:order-2">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-6">ikasoft Hakkında</h2>
                <p class="text-lg text-slate-600 dark:text-brand-muted mb-6 leading-relaxed">
                    10 yılı aşkın süredir dijital dünyada iz bırakan çözümler üretiyoruz. Full-stack geliştiriciler, ürün tasarımcıları ve stratejistlerden oluşan uzman ekibimizle, teknolojiyi işinizin hizmetine sunuyoruz.
                </p>
                <p class="text-slate-600 dark:text-brand-muted mb-8 leading-relaxed">
                    Laravel, PHP, JavaScript ve modern frontend framework'leri konusundaki derin uzmanlığımızla, karmaşık problemleri basit ve etkili çözümlere dönüştürüyoruz.
                </p>
                
                <ul class="space-y-4">
                    <li class="flex items-center text-slate-700 dark:text-brand-muted">
                        <svg class="w-5 h-5 text-green-500 dark:text-brand-neon mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Şeffaf ve çevik proje yönetimi
                    </li>
                    <li class="flex items-center text-slate-700 dark:text-brand-muted">
                        <svg class="w-5 h-5 text-green-500 dark:text-brand-neon mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Düzenli raporlama ve iletişim
                    </li>
                    <li class="flex items-center text-slate-700 dark:text-brand-muted">
                        <svg class="w-5 h-5 text-green-500 dark:text-brand-neon mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Uzun vadeli teknoloji iş ortaklığı
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-20 bg-white dark:bg-brand-black transition-colors duration-300">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">Projeniz İçin Bizimle İletişime Geçin</h2>
            <p class="text-lg text-slate-600 dark:text-brand-muted">Hayalinizdeki projeyi hayata geçirmek için ilk adımı atın. Size özel teklifimizi hazırlayalım.</p>
        </div>

        @if(session('success'))
            <div class="mb-8 p-4 bg-green-50 dark:bg-green-500/10 border border-green-200 dark:border-green-500/20 text-green-700 dark:text-green-500 rounded-lg flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ session('success') }}
            </div>
        @endif

        <form id="contactForm" action="{{ route('contact.store') }}" method="POST" class="space-y-6 bg-slate-50 dark:bg-brand-surface p-8 rounded-2xl border border-slate-100 dark:border-white/5 shadow-sm">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 dark:text-brand-muted mb-1">Ad Soyad</label>
                    <input type="text" name="name" id="name" required class="w-full p-3 rounded-lg border-slate-300 dark:bg-brand-black dark:border-white/10 dark:text-white shadow-sm focus:border-blue-500 dark:focus:border-brand-neon focus:ring-blue-500 dark:focus:ring-brand-neon dark:placeholder-white/20" placeholder="Adınız Soyadınız">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 dark:text-brand-muted mb-1">E-posta Adresi</label>
                    <input type="email" name="email" id="email" required class="w-full p-3 rounded-lg border-slate-300 dark:bg-brand-black dark:border-white/10 dark:text-white shadow-sm focus:border-blue-500 dark:focus:border-brand-neon focus:ring-blue-500 dark:focus:ring-brand-neon dark:placeholder-white/20" placeholder="ornek@sirket.com">
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="company" class="block text-sm font-medium text-slate-700 dark:text-brand-muted mb-1">Firma Adı (Opsiyonel)</label>
                    <input type="text" name="company" id="company" class="w-full p-3 rounded-lg border-slate-300 dark:bg-brand-black dark:border-white/10 dark:text-white shadow-sm focus:border-blue-500 dark:focus:border-brand-neon focus:ring-blue-500 dark:focus:ring-brand-neon dark:placeholder-white/20" placeholder="Şirketiniz">
                </div>
                <div>
                    <label for="budget" class="block text-sm font-medium text-slate-700 dark:text-brand-muted mb-1">Proje Bütçesi</label>
                    <select name="budget" id="budget" class="w-full p-3 rounded-lg border-slate-300 dark:bg-brand-black dark:border-white/10 dark:text-white shadow-sm focus:border-blue-500 dark:focus:border-brand-neon focus:ring-blue-500 dark:focus:ring-brand-neon">
                        <option value="">Seçiniz</option>
                        <option value="50k-100k">50.000₺ - 100.000₺</option>
                        <option value="100k-250k">100.000₺ - 250.000₺</option>
                        <option value="250k+">250.000₺ +</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="message" class="block text-sm font-medium text-slate-700 dark:text-brand-muted mb-1">Proje Detayları</label>
                <textarea name="message" id="message" rows="4" required class="w-full p-3 rounded-lg border-slate-300 dark:bg-brand-black dark:border-white/10 dark:text-white shadow-sm focus:border-blue-500 dark:focus:border-brand-neon focus:ring-blue-500 dark:focus:ring-brand-neon dark:placeholder-white/20" placeholder="Projenizden kısaca bahsedin..."></textarea>
            </div>

            <div class="pt-2">
                <button type="submit" id="submitBtn" class="w-full flex justify-center items-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium dark:font-bold text-white dark:text-brand-black bg-blue-600 dark:bg-brand-neon hover:bg-blue-700 dark:hover:bg-brand-neon/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 dark:focus:ring-brand-neon transition disabled:opacity-50 disabled:cursor-not-allowed">
                    <span id="submitText">Teklif Talep Et</span>
                    <svg id="submitSpinner" class="hidden animate-spin ml-2 h-5 w-5 text-white dark:text-brand-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </button>
            </div>
        </form>
    </div>
</section>

<!-- Notification Toast Container -->
<div id="notification" class="fixed top-4 right-4 z-50 hidden">
    <div id="notificationContent" class="bg-green-50 dark:bg-green-500/10 border border-green-200 dark:border-green-500/20 text-green-700 dark:text-green-500 rounded-lg shadow-lg p-4 flex items-center min-w-[300px] max-w-md animate-slide-in">
        <svg id="notificationIcon" class="w-6 h-6 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <div>
            <p id="notificationTitle" class="font-semibold">Başarılı!</p>
            <p id="notificationMessage" class="text-sm">Teklif talebiniz başarıyla alındı! En kısa sürede size dönüş yapacağız.</p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contactForm');
    const submitBtn = document.getElementById('submitBtn');
    const submitText = document.getElementById('submitText');
    const submitSpinner = document.getElementById('submitSpinner');
    const notification = document.getElementById('notification');
    const notificationMessage = document.getElementById('notificationMessage');

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        // Disable button and show spinner
        submitBtn.disabled = true;
        submitText.textContent = 'Gönderiliyor...';
        submitSpinner.classList.remove('hidden');

        // Get form data
        const formData = new FormData(form);

        // Submit via AJAX
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            }
        })
        .then(response => {
            return response.json().then(data => {
                if (!response.ok) {
                    throw { data, status: response.status };
                }
                return data;
            });
        })
        .then(data => {
            if (data.success) {
                // Show success notification
                showNotification(data.message || 'Teklif talebiniz başarıyla alındı! En kısa sürede size dönüş yapacağız.');
                
                // Reset form
                form.reset();
            } else {
                // Show error notification
                showNotification(data.message || 'Bir hata oluştu. Lütfen tekrar deneyin.', 'error');
            }
            
            // Reset button state
            submitBtn.disabled = false;
            submitText.textContent = 'Teklif Talep Et';
            submitSpinner.classList.add('hidden');
        })
        .catch(error => {
            console.error('Error:', error);
            // Show error notification
            const errorMessage = error.data?.message || 'Bir hata oluştu. Lütfen tekrar deneyin.';
            showNotification(errorMessage, 'error');
            
            // Reset button state
            submitBtn.disabled = false;
            submitText.textContent = 'Teklif Talep Et';
            submitSpinner.classList.add('hidden');
        });
    });

    function showNotification(message, type = 'success') {
        const notificationContent = document.getElementById('notificationContent');
        const notificationIcon = document.getElementById('notificationIcon');
        const notificationTitle = document.getElementById('notificationTitle');
        
        notificationMessage.textContent = message;
        
        // Update notification style and icon based on type
        if (type === 'error') {
            notificationTitle.textContent = 'Hata!';
            notificationContent.className = 'bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 text-red-700 dark:text-red-500 rounded-lg shadow-lg p-4 flex items-center min-w-[300px] max-w-md animate-slide-in';
            notificationIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>';
        } else {
            notificationTitle.textContent = 'Başarılı!';
            notificationContent.className = 'bg-green-50 dark:bg-green-500/10 border border-green-200 dark:border-green-500/20 text-green-700 dark:text-green-500 rounded-lg shadow-lg p-4 flex items-center min-w-[300px] max-w-md animate-slide-in';
            notificationIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>';
        }
        
        notification.classList.remove('hidden');
        
        // Auto hide after 5 seconds
        setTimeout(() => {
            notification.classList.add('hidden');
        }, 5000);
    }
});
</script>

<style>
@keyframes slide-in {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

.animate-slide-in {
    animation: slide-in 0.3s ease-out;
}
</style>

@endsection
