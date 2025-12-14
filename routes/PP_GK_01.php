<?php

use Illuminate\Support\Facades\Route;


// PP-GK-01
	Route::prefix('PP-GK-01')->name('PP_GK_01.')->namespace('PP_GK_01')->group(function(){
		// PP-GK-01-A

		Route::prefix('A')->name('A.')->namespace('A')->group(function(){
			//Common 
			Route::controller("CommonController")->group(function(){
				Route::get('file_sokongan','file_sokongan')->name('file_sokongan');
				Route::get('license-file','license_file')->name('license-file');
				Route::get('file','file')->name('file');
				Route::get('limbungan/{id}','limbungan')->name('limbungan');
				Route::get('file/keputusan','file_keputusan')->name('filekeputusan');
				Route::get('lpi/equipment/{group}','equipmentlpi')->name('equipmentlpi');
			});
			
			//USER
			Route::controller("UserController")->group(function(){
				Route::get('list','list')->name('list');
				Route::get('form/{id?}','form')->name('form');
				Route::get('appeal/{id}','rayuan')->name('appeal');

				Route::post('saveform','saveform')->name('saveform');
				Route::post('saverayuan/{id}','saverayuan')->name('saverayuan');

			});

			//FA
			Route::name('fa.')->prefix('fa')->group(function(){

				Route::controller("FaController")->group( function(){
					Route::get('list','list')->name('list');
					Route::get('form/{id?}','form')->name('form');

					Route::post('savesemakan/{id}','savesemakan')->name('savesemakan');
				});
				
				Route::prefix('lpi')->name('lpi.')->controller("FaInspectionController")->group( function(){
					Route::get('','list')->name('list');
					Route::post('/save/{version}','saveinspection')->name('saveinspection');
					Route::get('/view/{id?}','form')->name('form');
				});

			});

			//KDP
			Route::name('kdp.')->prefix('kdp')->group(function(){
				
				Route::controller("KdpController")->group( function(){
					Route::get('verify', 'verify')->name('verify');
					Route::get('verify/{id?}','verifyform')->name('verifyform');
					Route::post('saveverify/{id}','saveverify')->name('saveverify');
				});

				Route::controller("KdpSupportController")->group( function(){
					Route::get('support','support')->name('support');
					Route::get('support/{id?}','supportform')->name('supportform');
					Route::post('savesupport/{id}','savesupport')->name('savesupport');
				});

				Route::prefix('decision')->controller("KdpDecisionController")->group( function(){
					Route::get('','decision')->name('decision');
					Route::get('view/{id?}','decisionform')->name('decisionform');
					Route::post('save/{id}','savedecision')->name('savedecision');
				});

				Route::prefix('appeal')->controller("KdpAppealController")->group( function(){
					Route::get('','appeal')->name('appeal');
					Route::get('view/{id?}','appealform')->name('appealform');
					Route::post('save/{id}','saveappeal')->name('saveappeal');
				});

			});

			// PPW
			Route::name('ppw.')->prefix('ppw')->group(function(){

				Route::prefix('decision')->controller("PpwDecisionController")->group( function(){
					Route::get('','decision')->name('decision');
					Route::get('view/{id?}','decisionform')->name('decisionform');
					Route::post('save/{id}','savedecision')->name('savedecision');
				});

			});

			//kcspt
			Route::name('kcspt.')->prefix('kcspt')->group(function(){
				
				Route::prefix('appeal')->controller("KcsptAppealController")->group( function(){
					Route::get('','appeal')->name('appeal');
					Route::get('view/{id?}','appealform')->name('appealform');
					Route::post('save/{id}','saveappeal')->name('saveappeal');
				});

			});

			// PPN
			Route::name('ppn.')->prefix('ppn')->group(function(){

				Route::prefix('decision')->controller("PpnDecisionController")->group( function(){
					Route::get('','decision')->name('decision');
					Route::get('view/{id?}','decisionform')->name('decisionform');
					Route::post('save/{id}','savedecision')->name('savedecision');
				});

			});
		});

		// PP-GK-01-B

		Route::prefix('B')->name('B.')->namespace('B')->group(function(){

			//Common 
			Route::controller("CommonController")->group(function(){
				Route::get('file_sokongan','file_sokongan')->name('file_sokongan');
				Route::get('license-file','license_file')->name('license-file');
				Route::get('file','file')->name('file');
				Route::get('limbungan/{id}','limbungan')->name('limbungan');
				Route::get('file/keputusan','file_keputusan')->name('filekeputusan');
				Route::get('lpi/equipment/{group}','equipmentlpi')->name('equipmentlpi');
			});
			
			//USER
			Route::controller("UserController")->group(function(){
				Route::get('list','list')->name('list');
				Route::get('form/{id?}','form')->name('form');
				Route::get('appeal/{id}','rayuan')->name('appeal');

				Route::post('saveform','saveform')->name('saveform');
				Route::post('saverayuan/{id}','saverayuan')->name('saverayuan');

			});

			//fa
			Route::name('fa.')->prefix('fa')->group(function(){

				Route::controller("FaController")->group( function(){
					Route::get('list','list')->name('list');
					Route::get('form/{id?}','form')->name('form');

					Route::post('savesemakan/{id}','savesemakan')->name('savesemakan');
				});
				
				Route::prefix('lpi')->name('lpi.')->controller("FaInspectionController")->group( function(){
					Route::get('','list')->name('list');
					Route::post('/save/{version}','saveinspection')->name('saveinspection');
					Route::get('/view/{id?}','form')->name('form');
				});

			});

			//kdp
			Route::name('kdp.')->prefix('kdp')->group(function(){
				
				Route::controller("KdpController")->group( function(){
					Route::get('verify', 'verify')->name('verify');
					Route::get('verify/{id?}','verifyform')->name('verifyform');
					Route::post('saveverify/{id}','saveverify')->name('saveverify');
				});

				Route::prefix('support')->controller("KdpSupportController")->group( function(){
					Route::get('','support')->name('support');
					Route::get('view/{id?}','supportform')->name('supportform');
					Route::post('save/{id}','savesupport')->name('savesupport');
				});				

			});

			// PPW
			Route::name('ppw.')->prefix('ppw')->group(function(){

				Route::prefix('support')->controller("PpwSupportController")->group( function(){
					Route::get('','support')->name('support');
					Route::get('view/{id?}','supportform')->name('supportform');
					Route::post('save/{id}','savesupport')->name('savesupport');
				});

			});

			//kcspt
			Route::name('kcspt.')->prefix('kcspt')->group(function(){
				
				Route::prefix('support')->controller("kcsptSupportController")->group( function(){
					Route::get('','support')->name('support');
					Route::get('view/{id?}','supportform')->name('supportform');
					Route::post('save/{id}','savesupport')->name('savesupport');
				});

			});

			// PPN
			Route::name('ppn.')->prefix('ppn')->group(function(){
				Route::prefix('support')->controller("PpnSupportController")->group( function(){
					Route::get('','support')->name('support');
					Route::get('view/{id?}','supportform')->name('supportform');
					Route::post('save/{id}','savesupport')->name('savesupport');
				});

				Route::prefix('decision')->controller("PpnDecisionController")->group( function(){
					Route::get('','decision')->name('decision');
					Route::get('view/{id?}','decisionform')->name('decisionform');
					Route::post('save/{id}','savedecision')->name('savedecision');
				});

			});

			Route::name('fan.')->prefix('fan')->group(function(){
				
				Route::controller("FanController")->group( function(){
					Route::get('list', 'list')->name('list');
					Route::get('view/{id?}','form')->name('form');
					Route::post('save/{id}','savesemakan')->name('savesemakan');
				});
			});

			//ppl
			Route::name('ppl.')->prefix('ppl')->group(function(){
				
				Route::prefix('appeal')->controller("PplAppealController")->group( function(){
					Route::get('','appeal')->name('appeal');
					Route::get('view/{id?}','appealform')->name('appealform');
					Route::post('save/{id}','saveappeal')->name('saveappeal');
				});

			});

			//kcl
			Route::name('kcl.')->prefix('kcl')->group(function(){
				
				Route::prefix('appeal')->controller("KclAppealController")->group( function(){
					Route::get('','appeal')->name('appeal');
					Route::get('view/{id?}','appealform')->name('appealform');
					Route::post('save/{id}','saveappeal')->name('saveappeal');
				});

			});

			//pk
			Route::name('pk.')->prefix('pk')->group(function(){
				
				Route::prefix('decision')->controller("PkDecisionController")->group( function(){
					Route::get('','decision')->name('decision');
					Route::get('view/{id?}','decisionform')->name('decisionform');
					Route::post('save/{id}','savedecision')->name('savedecision');
				});

			});
		});
	});

	//END PP-GK-01