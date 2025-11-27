<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>@yield('title', 'ATF Certificate')</title>

        {{-- Bootstrap CSS (via CDN) --}}
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://kit.fontawesome.com/3369eef48a.js" crossorigin="anonymous"></script>

        {{-- Optional: Custom Styles --}}
        <style>
            body {
                background-color: #fff;
                color: #000;
            }

            .container {
                max-width: 1000px;
            }
        </style>
    </head>

    <body>

        {{-- Main Content --}}
        <main>

            <body onload="window.print();">
                <div class="container px-5 py-4" style="font-family: Arial, sans-serif; font-size: 14px;">
                    {{-- Header --}}
                    <div class="row header img">
                        <div class="col-12 d-flex align-items-center justify-content-center mb-3">
                            <div class="text-center">
                                <img src="{{ asset('images/jata - Copy.png') }}" alt="DOF Logo"
                                    style="width: 113px; height: auto; margin-bottom: 3px;">
                                <p class="fw-bold" style="font-size: 10px;">
                                    MINISTRY OF AGRICULTURE <br>
                                    AND FOOD SECURITY <br>
                                    DEPARTMENT OF FISHERIES MALAYSIA
                                </p>

                                <br>
                                <u style="font-size: 15px;">AUTHORISATION TO FISH OUTSIDE THE MALAYSIA EEZ</u>

                                <br>
                                <br>

                                <p>The Department of Fisheries Malaysia hereby gives the authorisation to carry out fishing activities outside the
                                    Malaysia EEZ to the vessel below:</p>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-12">
                            Name of Owner: <strong>ABC Fisheries Sdn Bhd</strong>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-12">
                            Address of Owner: <strong>Lot 12, Jalan Perusahaan, 43200 Selangor, Malaysia</strong>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            Phone No.: <strong>+60-3-1234-5678</strong>
                        </div>
                        <div class="col-6">
                            Fax No.: <strong>+60-3-8765-4321</strong>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            Email Address: <strong>info@abcfisheries.com</strong>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            Vessel Name: <strong>MT SEA ANGEL</strong>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            Vessel License No.: <strong>LIC-2024-001</strong>
                        </div>
                        <div class="col-6">
                            Vessel Registration No.: <strong>REG-5678</strong>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            IRCS No.: <strong>9MXYZ</strong>
                        </div>
                        <div class="col-6">
                            IMO No.: <strong>1234567</strong>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            Type of Vessel: <strong>Purse Seiner</strong>
                        </div>
                        <div class="col-6">
                            Type of Gear: <strong>Purse Seine</strong>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            Length of Vessel: <strong>36.5 m</strong>
                        </div>
                        <div class="col-6">
                            Width of Vessel: <strong>8.2 m</strong>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            Depth of Vessel: <strong>5.1 m</strong>
                        </div>
                        <div class="col-6">
                            Vessel Tonnage: <strong>250 GT</strong>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            Engine Horse Power: <strong>1,500 HP</strong>
                        </div>
                        <div class="col-6">
                            Engine Number: <strong>ENG-987654</strong>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            Port of Registry: <strong>Kuala Lumpur</strong>
                        </div>
                        <div class="col-6">
                            Flag of Registry: <strong>Malaysia</strong>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            IRCS No.: <strong>9MXYZ</strong>
                        </div>
                        <div class="col-6">
                            IMO No.: <strong>1234567</strong>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            Name of Operator: <strong>ABC Fisheries Operations</strong>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            Period of Validity: <strong>01 January 2025</strong>
                        </div>
                        <div class="col-6">
                            to: <strong>31 December 2025</strong>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            Area of Operation: <strong>Indian Ocean (IOTC Area)</strong>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            Target Species: <strong>Tuna and Tuna-like Species</strong>
                        </div>
                    </div>
                    <div class="row mb-7" style="margin-top: 30px;">
                        <div class="col-6">
                            Certified by: <div class="text-center">
                                {{-- <img src="{{ asset('images/sign.jpg') }}" alt="DOF Logo" width="110" height="60" /> --}}
                                <!-- <p style="font-size: 12px;"><strong>DATO’ HAJI ADNAN BIN HUSSAIN</strong></p> -->
                                <!-- <p style="font-size: 12px; margin-top: -10px;"><strong>Ketua Pengarah Perikanan</strong></p> -->

                            </div>
                        </div>
                        <div class="col-6">
                            Date: <strong>{{ date('d F Y') }}</strong>
                        </div>
                    </div>

                    <div class="row mb-3" style="margin-top: 30px;">
                        <h5 class="mb-3 mt-4">Key Terms and Conditions:</h5>
                        <ol class="list-group list-group-numbered mb-4" style="border: none;">
                            <li class="list-group-item" style="border: none;">
                                The Owner or Operator and Master of this vessel must at all times comply with the Malaysia Fisheries Act 1985 and all
                                regulations made thereunder, and the laws, rules, regulations and national policies from time to time in force in
                                Malaysia as well as the Indian Ocean Tuna Commission (IOTC) Resolutions.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                This ATF is only valid with a valid National Fishing License.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                This vessel is authorised only to fish for tuna and tuna-like species. Fishing activities are allowed in the area of
                                operation as stated in the ATF only.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                The Master of this vessel shall not engage in any IUU fishing activities within the IOTC Area and in relation to
                                species covered by the IOTC Agreement or by IOTC Conservation and Management Measures.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                The Master of this vessel shall not provide assistance to a vessel included in the IUU Vessel List in any way, or
                                engages in fishing processing operations with such a vessel or participates in transhipment or joint fishing
                                operations with such a vessel, except for the purpose of rendering assistance where such a vessel, or any person on
                                that vessel, is in danger or distress.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                All Malaysia tuna fishing vessels are not allowed to enter in the EEZ waters of other Countries without the permission
                                from the Competent Authorities of the Countries.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                All Malaysia tuna fishing vessels are not allowed to use fishing gears other than the licensed gears.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                The use of large-scale driftnets on the high seas and within the IOTC area of competence shall be prohibited.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                The Master of this vessel shall keep this ATF, National Fishing License, Vessel Registration Certificate and a bound
                                fishing national logbook / electronic logbook on board at all times, and shall produce these documents for inspection
                                upon the request of an authorised officer.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                Markings and identification: The vessel shall clearly display, on both sides and on its deck, its International Radio
                                Call Sign (IRCS) and the country (flag state) license / registration number in accordance with the National Standard
                                Specifications.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                Gear Marking: Fishing gear and fish aggregating devices (FAD) shall be marked appropriately. Marker buoys and similar
                                objects shall be clearly marked with the letter(s) and/or number(s) of the vessel to which they belong.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                Logbook: The Master shall maintain a record of the catch and size frequency in the logbook for each fishing trip and
                                submit it to DOFM electronically every month. Original recordings shall be kept on board for at least 12 months and
                                produced for inspection upon request.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                VMS: The Owner or Operator shall install and maintain a registered National VMS or other approved MTU, ensuring it is
                                fully operational and active at all times within the IOTC area of competence.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                VMS Integrity: Masters shall ensure VMS reports are not tampered with, antennae are not obstructed, power supply is
                                not interrupted, and the device is not removed. Any technical failure must be immediately reported to DOFM.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                Catch Landing: The Master shall ensure that one hundred percent (100%) of its catch is landed/transhipped at a
                                designated port in Malaysia or any designated port authorized by the Director General of Fisheries Malaysia.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                Longliners (Marine Turtles): The Master shall ensure line cutters and de-hookers are always on board to facilitate the
                                appropriate handling and prompt release of caught or entangled marine turtles.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                Purse Seiners (Marine Turtles): The master shall avoid encirclement of marine turtles and take measures to safely
                                release them following IOTC guidelines if unintentionally encircled or entangled. This includes stopping the net roll
                                to disentangle the turtle without injury and carrying/employing dip nets.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                Seabird Mitigation: The Master shall implement at least two of three seabird mitigation measures: night setting with
                                minimum deck lighting, bird-scaring lines, and line weighting. Alternatively, hook-shielding devices can be used south
                                of 25°S.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                Prohibited Targeting: The Master is prohibited from using the vessel to target marine turtle, mobulid rays, sharks,
                                and must follow live release handling procedures (e.g., prohibition of gaffing of rays).
                            </li>
                            <li class="list-group-item" style="border: none;">
                                Safe Release and Reporting: The Master must ensure the safe release of unintentionally caught marine turtle, mobulid
                                rays, and sharks, and record and report all interactions and incidents in the Logbook.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                Prohibited Species: Fishing, storing, retaining on board, transhipping or landing any part or whole carcass of
                                thresher sharks (family Alopiidae), Oceanic whitetip shark, and mobulid rays is prohibited.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                Sharks (Release/Utilisation): The Master is encouraged to release all sharks alive or shall discard dead or fully
                                utilize their entire catches (blue sharks only) if accidentally caught. Shark finning, purchase, offer for sale, and
                                sale of removed fins is prohibited for all Malaysian Tuna Vessels.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                Data Buoys: Intentional fishing within one (1) nautical mile of a data buoy or intentional interaction (e.g., taking
                                on board, encircling with gear, cutting anchor line) is prohibited. The Operator must report any damaged data buoy to
                                DOFM.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                Minimum Size: The Master shall not retain on board, trans-ship, or land any specimen smaller than 60 cm Lower Jaw Fork
                                Length (LJFL) of Striped Marlin, Black Marlin, Blue Marlin, and Indo Pacific Sailfish, and must ensure the safe
                                release of unintentionally caught specimens.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                Purse Seiners (Cetacean/Whale Shark): Vessels are prohibited from intentionally setting fishing gear around a cetacean
                                or whale shark. If unintentionally encircled, all reasonable steps must be taken to ensure safe release.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                Sighting Report: Any interactions or sighting with cetaceans, whale shark, marine turtles, and seabirds shall be
                                recorded and reported by the Master as required in the National Logbook.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                Purse Seiners (Retention): The Master shall ensure they retain and land, to the extent practicable, all bigeye tuna,
                                skipjack tuna, and yellowfin tuna caught, except fish unfit for human consumption.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                Purse Seiners (Non-Target Retention): The Master shall retain and land, to the extent practicable, non-targeted
                                species like other tunas, rainbow runner, dolphinfish, triggerfish, billfish, wahoo, and barracuda, except those unfit
                                for consumption or prohibited by law.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                Longliners (Retention): The Master shall retain and land all bigeye tuna, skipjack tuna, and yellowfin tuna caught.
                                They must take all reasonable steps for the safe release of non-targeted species taken alive, and land all dead
                                non-targeted species, except those unfit for consumption.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                Discard/Retention Record: The Master shall record the event in the relevant logbook, including the estimated tonnage
                                and species composition of discarded fish and retained fish from that fishing operation.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                Prohibited Aids: This fishing vessel is prohibited from using aircrafts and unmanned aerial vehicles as fishing aids,
                                including support and supply vessels, in the High Seas and within the IOTC Area of competence.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                Prohibited Lights: The fishing vessel and other associated vessels are prohibited from using, installing or operating
                                surface or submerged artificial lights for the purpose of aggregating tuna and tuna-like species beyond territorial
                                waters. The use of lights on DFADs is also prohibited.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                Port State Cooperation: The Master shall give full cooperation to the Competent Authorities of the Port State for
                                vessel inspection on Port State Measures to combat IUU fishing.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                Transhipment (LSTLVs): The vessel must be authorized to tranship at sea by DOFM and notify DOFM at least 24 hours in
                                advance with the following details: LSTLV name/ID, carrier vessel name/ID/product, tonnage, date/location of
                                transhipment, and geographic location of catches.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                Transhipment Declaration (LSTLV): The master of the LSTLV shall complete and transmit the IOTC Transhipment
                                Declaration to DOFM no later than 5 working days after the transhipment.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                Transhipment Declaration (Carrier): The Master of the receiving carrier vessel shall complete and transmit the IOTC
                                transhipment declaration to the IOTC Secretariat and DOFM within 24 hours of the completion of the transhipment.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                Carrier Vessel Observer: The Owner of the receiving carrier vessel must ensure the carrier vessel has an IOTC observer
                                on board in accordance with the IOTC Regional Observer Programme (ROP).
                            </li>
                            <li class="list-group-item" style="border: none;">
                                Carrier Vessel Stowage: Carrier vessels authorized to receive transhipments shall separate and stow transhipped fish
                                by fishing vessel and develop a stowage plan to show the locations, quantities, and major species in the hold.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                Observer/Monitoring Alternatives: The Owner or Operator shall participate at least 5% of their vessels in the Regional
                                Observer Scheme (ROS) OR install and maintain CCTV on board OR Electronic Monitoring System (EMS), ensuring the
                                monitoring system is fully operational and not tampered with.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                The Owner of the vessel that import / export bigeye tuna shall comply with the IOTC Bigeye Tuna Statistical Programme
                                and submit the statistical documents to the Authorities.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                Allocated catch limit for yellowfin tuna (YFT) for Malaysian Fishing Vessel in accordance with Resolution 21/01 is
                                2000 mt for the total year to rebuilding the Indian ocean YFT stocks. The Master of the vessel must make sure the
                                total catch for YFT for the current year is limited to 200 mt per vessel.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                The annual catch limit for Skipjack (SKJ), calculated by applying the HCR, for 2024 to 2026 is 628,606 mt for all IOTC
                                CPC. The Master of the vessel must make sure the total catch for HCR for the current year is limited to 1000 mt per
                                vessel.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                The annual catch limit for billfish; Striped Marlin: 3,260 mt, Black Marlin: 9,932 mt, Blue Marlin: 11,930 mt and Indo
                                Pacific Sailfish: 25,000 mt. The Master of the vessel must make sure the total catch does not exceed the catch limit
                                for the current year.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                The Total Allowable Catch (TAC) for bigeye tuna (BET) for 2024 & 2025 shall be 80,583 mt in 2024 and 2025 in
                                accordance with Resolution 22/03. Allocated catch limit for BET for all Malaysian Fishing Vessel is 2000 mt for the
                                total year to rebuilding the Indian ocean BET stocks. The Master of the vessel must make sure the total catch for YFT
                                for the current year is limited to 200 mt per vessel.
                            </li>
                            <li class="list-group-item" style="border: none;">
                                The Master of this vessel shall ensure that, except where necessary for securing the safety of a ship and those on
                                board or saving life at sea, shall make all reasonable efforts to combat, minimize and eliminate abandoned, lost or
                                discarded fishing gear, do not discard or abandon fishing gear at sea; and making every reasonable effort to retrieve
                                the fishing gear.
                            </li>
                        </ol>

                        <p class="mt-4">
                            FAILURE TO COMPLY WITH THE FISHERIES ACT 1985 [ACT 317] AND REGULATION, TERMS AND CONDITIONS OF THE LICENCE AND TERMS AND
                            CONDITION OF THE ATF,
                            MAY, IN ADDITION TO ANY JUDICIARY PENALTIES THAT MAY BE INCURRED, RESULT IN THE SUSPENSION OR CANCELLATION OF THE LICENCE,
                            EITHER TEMPORARILY OR
                            PERMANENTLY
                        </p>
                    </div>

                </div>
            </body>
        </main>

        {{-- Bootstrap JS (optional) --}}
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    </body>

</html>
