<?php

use Illuminate\Support\Facades\Route;

Route::prefix('vessel/license')->name('vessel.license.')->group(function(){

		//LESEN VESSEL BARU
		Route::prefix('new')->name('new.')->controller("vessel\NewController")->group(function(){
			Route::get('','index')->name('index');
			route::get('/list','list')->name('list');
			Route::get('file','file')->name('file');
			route::get('limbungan/{id}','limbungan')->name('limbungan');
			Route::get('rayuan/{vessel}/{id}','rayuan')->name('rayuan');
			Route::post('rayuan/{vessel}/{id}','saverayuan')->name('saverayuan');
			route::get('{vessel}/{id?}','form')->name('form');
			Route::post('{vessel}/{id?}','saveform')->name('saveform');
		});
		
		//LESEN VESSEL TERPAKAI
		Route::prefix('used')->name('used.')->controller("vessel\UsedController")->group(function(){
			Route::get('','index')->name('index');
			Route::get('/list','list')->name('list');
			Route::get('file','file')->name('file');
			Route::get('limbungan/{id}','limbungan')->name('limbungan');
			Route::get('license-file','license-file')->name('license-file');

			Route::get('rayuan/{vessel}/{id}','rayuan')->name('rayuan');
			Route::post('rayuan/{vessel}/{id}','saverayuan')->name('saverayuan');
			Route::get('{vessel}/{id?}','form')->name('form');
			Route::post('{vessel}/{id?}','saveform')->name('saveform');
			
		});
	});

	//END MODUL PERMOHONAN LESEN VESSEL

    //MODUL PPW

    Route::prefix('ppw')->name('ppw.')->group(function(){

		Route::prefix('vessel')->name('vessel.')->group(function(){

			Route::prefix('new')->name('new.')->controller("Ppw\Vessel\NewController")->group(function(){
				Route::get('review','formlist')->name('review');
				Route::get('review/{id}}','form')->name('reviewview');
				Route::get('file','file')->name('file');
				Route::post('savesemakan','savesemakan')->name('savesemakan');

				//appeal @ rayuan
				Route::get('appeal','appeallist')->name('appeal');
				Route::get('appeal/{id}}','formappeal')->name('appealview');
				Route::post('saveappeal','saveappeal')->name('saveappeal');

				Route::get('limbungan/{id}','limbungan')->name('limbungan');

			});

			Route::prefix('used')->name('used.')->controller("Ppw\Vessel\UsedController")->group(function(){
				Route::get('review','formlist')->name('review');
				Route::get('review/{id}}','form')->name('reviewview');
				Route::get('file','file')->name('file');
				Route::post('savesemakan','savesemakan')->name('savesemakan');
				Route::get('license-file','license-file')->name('license-file');

				//appeal @ rayuan
				Route::get('appeal','appeallist')->name('appeal');
				Route::get('appeal/{id}}','formappeal')->name('appealview');
				Route::post('saveappeal','saveappeal')->name('saveappeal');

				Route::get('limbungan/{id}','limbungan')->name('limbungan');

			});
		});
	});

	// END MODUL PPW

	//MODUL PPL

	Route::prefix('ppl')->name('ppl.')->group(function(){

		Route::prefix('vessel')->name('vessel.')->group(function(){

			Route::prefix('new')->name('new.')->controller("Ppl\Vessel\NewController")->group(function(){
				Route::get('review','formlist')->name('review');
				Route::get('review/{id}}','form')->name('reviewview');
				Route::get('file','file')->name('file');
				Route::post('savesemakan','savesemakan')->name('savesemakan');

				//appeal @ rayuan
				Route::get('appeal','appeallist')->name('appeal');
				Route::get('appeal/{id}}','formappeal')->name('appealview');
				Route::post('saveappeal','saveappeal')->name('saveappeal');

				Route::get('limbungan/{id}','limbungan')->name('limbungan');

			});

			Route::prefix('used')->name('used.')->controller("Ppl\Vessel\UsedController")->group(function(){
				Route::get('review','formlist')->name('review');
				Route::get('review/{id}}','form')->name('reviewview');
				Route::get('file','file')->name('file');
				Route::post('savesemakan','savesemakan')->name('savesemakan');
				Route::get('license-file','license-file')->name('license-file');

				//appeal @ rayuan
				Route::get('appeal','appeallist')->name('appeal');
				Route::get('appeal/{id}}','formappeal')->name('appealview');
				Route::post('saveappeal','saveappeal')->name('saveappeal');

				Route::get('limbungan/{id}','limbungan')->name('limbungan');

			});
		});
	});

	// END MODUL PPL

	//MODUL PPLD

	Route::prefix('ppld')->name('ppld.')->group(function(){

		Route::prefix('vessel')->name('vessel.')->group(function(){

			Route::prefix('new')->name('new.')->controller("Ppld\Vessel\NewController")->group(function(){
				Route::get('review','formlist')->name('review');
				Route::get('review/{id}}','form')->name('reviewview');
				Route::get('file','file')->name('file');
				Route::post('savesemakan','savesemakan')->name('savesemakan');

				//appeal @ rayuan
				Route::get('appeal','appeallist')->name('appeal');
				Route::get('appeal/{id}}','formappeal')->name('appealview');
				Route::post('saveappeal','saveappeal')->name('saveappeal');

				Route::get('limbungan/{id}','limbungan')->name('limbungan');

			});

			Route::prefix('used')->name('used.')->controller("Ppld\Vessel\UsedController")->group(function(){
				Route::get('review','formlist')->name('review');
				Route::get('review/{id}}','form')->name('reviewview');
				Route::get('file','file')->name('file');
				Route::post('savesemakan','savesemakan')->name('savesemakan');
				Route::get('license-file','license-file')->name('license-file');

				//appeal @ rayuan
				Route::get('appeal','appeallist')->name('appeal');
				Route::get('appeal/{id}}','formappeal')->name('appealview');
				Route::post('saveappeal','saveappeal')->name('saveappeal');

				Route::get('limbungan/{id}','limbungan')->name('limbungan');

			});
		});
	});

	// END MODUL PPLD

	//MODUL KCL

	Route::prefix('kcl')->name('kcl.')->group(function(){

		Route::prefix('vessel')->name('vessel.')->group(function(){

			Route::prefix('new')->name('new.')->controller("Kcl\Vessel\NewController")->group(function(){
				Route::get('support','formlist')->name('support');
				Route::get('support/{id}}','form')->name('supportview');
				Route::get('file','file')->name('file');
				Route::post('savesemakan','savesemakan')->name('savesemakan');

				//appeal @ rayuan
				Route::get('appeal','appeallist')->name('appeal');
				Route::get('appeal/{id}}','formappeal')->name('appealview');
				Route::post('saveappeal','saveappeal')->name('saveappeal');

				Route::get('limbungan/{id}','limbungan')->name('limbungan');

			});

			Route::prefix('used')->name('used.')->controller("Kcl\Vessel\UsedController")->group(function(){
				Route::get('support','formlist')->name('support');
				Route::get('support/{id}}','form')->name('supportview');
				Route::get('file','file')->name('file');
				Route::post('savesemakan','savesemakan')->name('savesemakan');
				Route::get('license-file','license-file')->name('license-file');

				//appeal @ rayuan
				Route::get('appeal','appeallist')->name('appeal');
				Route::get('appeal/{id}}','formappeal')->name('appealview');
				Route::post('saveappeal','saveappeal')->name('saveappeal');

				Route::get('limbungan/{id}','limbungan')->name('limbungan');

			});
		});
	});

	// END MODUL KCL

	//MODUL KCLD

	Route::prefix('kcld')->name('kcld.')->group(function(){

		Route::prefix('vessel')->name('vessel.')->group(function(){

			Route::prefix('new')->name('new.')->controller("Kcld\Vessel\NewController")->group(function(){
				Route::get('support','formlist')->name('support');
				Route::get('support/{id}}','form')->name('supportview');
				Route::get('file','file')->name('file');
				Route::post('savesemakan','savesemakan')->name('savesemakan');

				//appeal @ rayuan
				Route::get('appeal','appeallist')->name('appeal');
				Route::get('appeal/{id}}','formappeal')->name('appealview');
				Route::post('saveappeal','saveappeal')->name('saveappeal');

				Route::get('limbungan/{id}','limbungan')->name('limbungan');

			});

			Route::prefix('used')->name('used.')->controller("Kcld\Vessel\UsedController")->group(function(){
				Route::get('support','formlist')->name('support');
				Route::get('support/{id}}','form')->name('supportview');
				Route::get('file','file')->name('file');
				Route::post('savesemakan','savesemakan')->name('savesemakan');
				Route::get('license-file','license-file')->name('license-file');

				//appeal @ rayuan
				Route::get('appeal','appeallist')->name('appeal');
				Route::get('appeal/{id}}','formappeal')->name('appealview');
				Route::post('saveappeal','saveappeal')->name('saveappeal');

				Route::get('limbungan/{id}','limbungan')->name('limbungan');

			});
		});
	});

	//END MODUL KCLD

	//MODUL PK

	Route::prefix('pk')->name('pk.')->group(function(){

		Route::prefix('vessel')->name('vessel.')->group(function(){

			Route::prefix('new')->name('new.')->controller("Pk\Vessel\NewController")->group(function(){
				Route::get('support','formlist')->name('support');
				Route::get('support/{id}}','form')->name('supportview');
				Route::get('file','file')->name('file');
				Route::post('savesemakan','savesemakan')->name('savesemakan');
				Route::get('decision','decisionlist')->name('decision');
				Route::get('decision/appeal','decisionappeallist')->name('decisionappeallist');
				Route::get('decision/appeal/{id}','decisionappealview')->name('decisionappealview');

				Route::get('decision/{id}}','decisionview')->name('decisionview');
				Route::post('decision/{id}}','savedecision')->name('savedecision');

				//appeal @ rayuan
				Route::get('appeal','appeallist')->name('appeal');
				Route::get('appeal/{id}}','formappeal')->name('appealview');
				Route::post('saveappeal','saveappeal')->name('saveappeal');

				Route::get('limbungan/{id}','limbungan')->name('limbungan');

				Route::get('laporan','laporanlist')->name('laporanlist');
				Route::get('laporan/{id}','laporanpdf')->name('laporanpdf');

			});

			Route::prefix('used')->name('used.')->controller("Pk\Vessel\UsedController")->group(function(){
				Route::get('support','formlist')->name('support');
				Route::get('support/{id}}','form')->name('supportview');
				Route::get('file','file')->name('file');
				Route::post('savesemakan','savesemakan')->name('savesemakan');
				Route::get('license-file','license-file')->name('license-file');
				Route::get('decision','decisionlist')->name('decision');
				Route::get('decision/appeal','decisionappeallist')->name('decisionappeallist');
				Route::get('decision/appeal/{id}','decisionappealview')->name('decisionappealview');

				Route::get('decision/{id}}','decisionview')->name('decisionview');
				Route::post('decision/{id}}','savedecision')->name('savedecision');

				//appeal @ rayuan
				Route::get('appeal','appeallist')->name('appeal');
				Route::get('appeal/{id}}','formappeal')->name('appealview');
				Route::post('saveappeal','saveappeal')->name('saveappeal');

				Route::get('limbungan/{id}','limbungan')->name('limbungan');

				Route::get('laporan','laporanlist')->name('laporanlist');
				Route::get('laporan/{id}','laporanpdf')->name('laporanpdf');
			});
		});
	});

	// END MODUL PK


    //Modul FA
	Route::prefix('fa')->name('fa.')->group(function () {

		Route::prefix('vessel')->name('vessel.')->group(function(){

			Route::prefix('new')->name('new.')->controller("FA\Vessel\NewController")->group(function(){
				Route::get('list','formlist')->name('formlist');
				Route::get('list/{id}}','form')->name('formview');
				Route::get('file','file')->name('file');
				Route::post('savesemakan','savesemakan')->name('savesemakan');

				//appeal @ rayuan
				Route::get('appeal','appeallist')->name('appeal');
				Route::get('appeal/{id}}','formappeal')->name('appealview');
				Route::post('saveappeal','saveappeal')->name('saveappeal');

				Route::get('limbungan/{id}','limbungan')->name('limbungan');

			});

			Route::prefix('used')->name('used.')->controller("FA\Vessel\UsedController")->group(function(){
				Route::get('list','formlist')->name('formlist');
				Route::get('list/{id}}','form')->name('formview');
				Route::get('file','file')->name('file');
				Route::post('savesemakan','savesemakan')->name('savesemakan');
				Route::get('license-file','license-file')->name('license-file');

				Route::controller("FA\Vessel\InspectionController")->group(function(){
					Route::get('lpi','inspectionlist')->name('inspection');
					Route::get('lpi/{id}}','inspectionform')->name('inspectionform');
					Route::post('savelpi/{version}','saveinspection')->name('saveinspection');
					Route::get('lpi/equipment/{group}','equipmentlpi')->name('equipmentlpi');
				});
				
				//appeal @ rayuan
				Route::get('appeal','appeallist')->name('appeal');
				Route::get('appeal/{id}}','formappeal')->name('appealview');
				Route::post('saveappeal','saveappeal')->name('saveappeal');

				Route::get('limbungan/{id}','limbungan')->name('limbungan');

			});
		});

	});
	// END MODUL FA

	//Modul KDP

	Route::prefix('kdp')->name('kdp.')->group(function () {

		Route::prefix('vessel')->name('vessel.')->group(function(){

			Route::prefix('new')->name('new.')->controller("KDP\Vessel\NewController")->group(function(){
				Route::get('support','formlist')->name('support');
				Route::get('support/{id}}','form')->name('supportview');
				Route::get('file','file')->name('file');
				Route::post('savesemakan','savesemakan')->name('savesemakan');

				//appeal @ rayuan
				Route::get('appeal','appeallist')->name('appeal');
				Route::get('appeal/{id}}','formappeal')->name('appealview');
				Route::post('saveappeal','saveappeal')->name('saveappeal');

				Route::get('limbungan/{id}','limbungan')->name('limbungan');

			});

			Route::prefix('used')->name('used.')->controller("KDP\Vessel\UsedController")->group(function(){
				//verify @ pengesahan tarikh
				Route::get('verify',action: 'verifylist')->name('verify');
				Route::get('verify/{id}}','formverify')->name('verifyview');
				Route::post('saveverify','saveverify')->name('saveverify');			
				
				Route::get('support','formlist')->name('support');
				Route::get('support/{id}}','form')->name('supportview');
				Route::get('file','file')->name('file');
				Route::post('savesemakan','savesemakan')->name('savesemakan');
				Route::get('license-file','license-file')->name('license-file');

				//appeal @ rayuan
				Route::get('appeal','appeallist')->name('appeal');
				Route::get('appeal/{id}}','formappeal')->name('appealview');
				Route::post('saveappeal','saveappeal')->name('saveappeal');

				Route::get('limbungan/{id}','limbungan')->name('limbungan');

			});
		});
	});

	//END MODUL KDP

	//MODUL KCSPT

	Route::prefix('kcspt')->name('kcspt.')->group(function(){

		Route::prefix('vessel')->name('vessel.')->group(function(){

			Route::prefix('new')->name('new.')->controller("Kcspt\Vessel\NewController")->group(function(){
				Route::get('review','formlist')->name('review');
				Route::get('review/{id}}','form')->name('reviewview');
				Route::get('file','file')->name('file');
				Route::post('savesemakan','savesemakan')->name('savesemakan');

				//appeal @ rayuan
				Route::get('appeal','appeallist')->name('appeal');
				Route::get('appeal/{id}}','formappeal')->name('appealview');
				Route::post('saveappeal','saveappeal')->name('saveappeal');

				Route::get('limbungan/{id}','limbungan')->name('limbungan');

			});

			Route::prefix('used')->name('used.')->controller("Kcspt\Vessel\UsedController")->group(function(){
				Route::get('review','formlist')->name('review');
				Route::get('review/{id}}','form')->name('reviewview');
				Route::get('file','file')->name('file');
				Route::post('savesemakan','savesemakan')->name('savesemakan');
				Route::get('license-file','license-file')->name('license-file');

				//appeal @ rayuan
				Route::get('appeal','appeallist')->name('appeal');
				Route::get('appeal/{id}}','formappeal')->name('appealview');
				Route::post('saveappeal','saveappeal')->name('saveappeal');

				Route::get('limbungan/{id}','limbungan')->name('limbungan');

			});
		});
	});

	//END MODUL KCSPT


	//MODUL PPN

	Route::prefix('ppn')->name('ppn.')->group(function(){
		Route::prefix('vessel')->name('vessel.')->group(function(){

			Route::prefix('new')->name('new.')->controller("Ppn\Vessel\NewController")->group(function(){
				Route::get('support','formlist')->name('support');
				Route::get('support/{id}}','form')->name('supportview');
				Route::get('file','file')->name('file');
				Route::post('savesemakan','savesemakan')->name('savesemakan');

				//appeal @ rayuan
				Route::get('appeal','appeallist')->name('appeal');
				Route::get('appeal/{id}}','formappeal')->name('appealview');
				Route::post('saveappeal','saveappeal')->name('saveappeal');

				Route::get('limbungan/{id}','limbungan')->name('limbungan');

			});

			Route::prefix('used')->name('used.')->controller("Ppn\Vessel\UsedController")->group(function(){
				Route::get('support','formlist')->name('support');
				Route::get('support/{id}}','form')->name('supportview');
				Route::get('file','file')->name('file');
				Route::post('savesemakan','savesemakan')->name('savesemakan');
				Route::get('license-file','license-file')->name('license-file');

				//appeal @ rayuan
				Route::get('appeal','appeallist')->name('appeal');
				Route::get('appeal/{id}}','formappeal')->name('appealview');
				Route::post('saveappeal','saveappeal')->name('saveappeal');

				Route::get('limbungan/{id}','limbungan')->name('limbungan');

			});
		});
	});

	//END MODUL PPN