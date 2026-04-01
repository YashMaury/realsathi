<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ration Verification - {{ env('APP_NAME') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
            /* Ensures colors print exactly as seen on screen */
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }


        /* ---------------------------------------------------
           Receipt Container - Fixed to HALF A4 SIZE (148.5mm)
           A4 = 210mm x 297mm | Half A4 (A5) = 210mm x 148.5mm
           --------------------------------------------------- */
        .receipt-box {
            width: 100%;
            max-width: 210mm;
            height: 200mm;
            /* Exactly half of an A4 page */
            background-color: white;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
            box-sizing: border-box;
        }

        /* Print Specific Overrides */
        @media print {
            @page {
                size: A4 portrait;
                margin: 0;
            }

            body {
                background-color: white;
                padding: 0;
                margin: 0;
            }

            .no-print {
                display: none !important;
            }

            .receipt-box {
                box-shadow: none !important;
                border: 1px dashed #ccc !important;
                /* Cut line reference */
                margin: 0 !important;
            }
        }
    </style>
</head>

<body class="p-4 flex flex-col items-center">

    <div
        class="max-w-[210mm] w-full mb-4 flex justify-between items-center bg-white p-3 rounded shadow border border-gray-200 no-print">
        <div class="flex gap-2">
            <button
                class="bg-indigo-100 text-indigo-800 font-bold px-3 py-1.5 rounded text-xs hover:bg-indigo-200 transition">View
                Ration Verification Receipt
            </button>
        </div>
        <button onclick="window.print()"
            class="bg-orange-500 text-white px-5 py-1.5 rounded font-bold shadow text-sm hover:bg-orange-600 transition flex items-center">
            Print Half A4
        </button>
    </div>

    <div class="receipt-box shadow-xl border border-gray-300 rounded-lg p-5">

        <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-50 rounded-bl-full -z-10 opacity-70"></div>

        <div class="flex justify-between items-start border-b border-gray-300 pb-3 mb-3 shrink-0">
            <div class="w-1/3">
                <h1 class="text-2xl font-black text-indigo-700 uppercase tracking-widest leading-none">
                    {{ env('APP_NAME') }}</h1>
                <p class="text-[9px] font-bold text-gray-500 mt-1 uppercase">{{ env('APP_MOTO') }}</p>
                <div class="text-[9px] text-gray-600 leading-tight mt-1">
                    <p>{{ env('APP_ADDRESS') }}</p>
                    <p>Email: {{ env('APP_EMAIL') }}</p>
                    <p>Web: {{ env('APP_URL') }}</p>
                </div>
            </div>

            <div class="w-1/3 text-center px-2 border-l border-r border-gray-200">
                <p class="text-[8px] font-bold text-orange-500 uppercase tracking-wider mb-0.5">Issued By
                    ({{ $response->user->roles->first()->name }})
                </p>
                <p class="text-[11px] font-black text-gray-800 uppercase leading-tight">
                    {{ $response->user->name }}
                </p>
                <p class="text-[9px] font-bold text-indigo-600 bg-indigo-50 inline-block px-1 rounded mt-0.5">
                    ID: {{ $response->user->username }}
                </p>
                <p class="text-[8px] text-gray-600 mt-1 leading-tight">
                    Jaiswal Cyber Cafe
                    <br>
                    {{ $response->user->address['village'] ?? '' }},
                    {{ $response->user->address['subdistrict'] ?? '' }},
                    <br>
                    {{ $response->user->address['district'] ?? '' }}
                    {{ $response->user->address['state'] ?? '' }}
                </p>
            </div>

            <div class="w-1/3 flex justify-end">
                <div
                    class="w-14 h-14 bg-white border border-gray-200 p-0.5 rounded shadow-sm flex flex-col items-center justify-center">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data={{ $response->application_no }}"
                        alt="Verify QR" class="w-full h-full object-contain">
                    <span class="text-[5px] text-gray-400 mt-0.5 uppercase tracking-widest">Scan to Verify</span>
                </div>
            </div>
        </div>

        <div class="shrink-0">
            <div
                class="flex justify-between items-center bg-gray-50/80 p-1.5 rounded text-[9px] border border-gray-200 mb-2">
                <div>
                    <span class="text-gray-500">Receipt:</span>
                    <span class="font-bold text-gray-800">#{{ $response->application_no }}</span>
                </div>
                <div>
                    <span class="text-gray-500">Date:</span>
                    <span class="font-bold text-gray-800">{{ $response->created_at->format('d M Y, H:i') }}</span>
                </div>
                <div>
                    <span class="text-gray-500">Txn ID:</span>
                    <span class="font-bold text-indigo-700">{{ $response->transaction->uuid ?? '' }}</span>
                </div>
                <div>
                    <span class="text-gray-500">Mode:</span> <span
                        class="font-bold text-gray-800">{{ $response->transaction->meta['meta']['method'] ?? '' }}</span>
                </div>
                <div>
                    <span
                        class="bg-green-100 text-green-700 px-1.5 py-0.5 rounded font-bold uppercase text-[8px] border border-green-200">{{ $response->response_data['status'] }}</span>
                </div>
            </div>

            <div class="flex justify-between items-end pb-2 mb-3 border-b border-dashed border-gray-300">
                <div>
                    <p class="text-[8px] font-bold text-gray-400 uppercase tracking-widest mb-0.5">
                        Billed To / Customer
                    </p>
                    <p class="text-[11px] font-bold text-gray-900">
                        {{ $response->user->name }}
                        {{-- <span class="text-[9px] text-gray-500 font-normal ml-1">(+91 9876543210)</span> --}}
                    </p>
                </div>
                <div class="text-right">
                    {{-- <p class="text-[8px] font-bold text-gray-400 uppercase tracking-widest mb-0.5" id="vendorName">
                        Powered by Protean</p> --}}
                    <p class="text-xs font-black text-indigo-700 uppercase" id="serviceName">
                        {{ $response->service->service ?? '' }}
                    </p>
                </div>
            </div>
        </div>

        <div class="flex-1 overflow-hidden">
            <h3 class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-2 border-b border-gray-100 pb-1">
                Application Details</h3>

            <div class="grid grid-cols-3 gap-y-2 gap-x-2 text-[9px]" id="dynamicDetails">
                <div>
                    <span class="block text-[8px] font-bold text-gray-400 uppercase tracking-widest mb-0.5">Ration
                        Number</span>
                    <span
                        class="text-gray-800 font-bold text-[10px] block break-words leading-tight uppercase">{{ $response->response_data['ration_no'] ?? '' }}</span>
                </div>
                <div>
                    <span class="block text-[8px] font-bold text-gray-400 uppercase tracking-widest mb-0.5">Shop
                        Name</span>
                    <span
                        class="text-gray-800 font-bold text-[10px] block break-words leading-tight">{{ $response->response_data['data']['shop_name'] ?? '' }}</span>
                </div>
                <div>
                    <span class="block text-[8px] font-bold text-gray-400 uppercase tracking-widest mb-0.5">Head
                        Name</span>
                    <span
                        class="text-gray-800 font-bold text-[10px] block break-words leading-tight">{{ $response->response_data['data']['head_name_en'] ?? '' }}</span>
                </div>
                <div>
                    <span class="block text-[8px] font-bold text-gray-400 uppercase tracking-widest mb-0.5">Father
                        Name</span>
                    <span
                        class="text-gray-800 font-bold text-[10px] block break-words leading-tight">{{ $response->response_data['data']['father_name_en'] ?? '' }}</span>
                </div>
                <div>
                    <span class="block text-[8px] font-bold text-gray-400 uppercase tracking-widest mb-0.5">Husband
                        Name</span>
                    <span
                        class="text-gray-800 font-bold text-[10px] block break-words leading-tight">{{ $response->response_data['data']['husband_name_en'] ?? '' }}</span>
                </div>
                <div>
                    <span class="block text-[8px] font-bold text-gray-400 uppercase tracking-widest mb-0.5">Area
                        Type</span>
                    <span
                        class="text-gray-800 font-bold text-[10px] block break-words leading-tight">{{ $response->response_data['data']['area'] ?? '' }}</span>
                </div>
            </div>
        </div>

        <!-- Address Details -->
        <div class="flex-1 overflow-hidden">
            <h3 class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-2 border-b border-gray-100 pb-1">
                Address Details</h3>

            <div class="grid grid-cols-3 gap-y-2 gap-x-2 text-[9px]" id="dynamicDetails">
                <div>
                    <span
                        class="block text-[8px] font-bold text-gray-400 uppercase tracking-widest mb-0.5">Colony</span>
                    <span
                        class="text-gray-800 font-bold text-[10px] block break-words leading-tight uppercase">{{ $response->response_data['data']['address']['colony'] ?? '' }}</span>
                </div>
                <div>
                    <span class="block text-[8px] font-bold text-gray-400 uppercase tracking-widest mb-0.5">Panchayat
                        Name</span>
                    <span
                        class="text-gray-800 font-bold text-[10px] block break-words leading-tight">{{ $response->response_data['data']['address']['panchayat_name'] ?? '' }}</span>
                </div>
                <div>
                    <span
                        class="block text-[8px] font-bold text-gray-400 uppercase tracking-widest mb-0.5">Village/Town</span>
                    <span
                        class="text-gray-800 font-bold text-[10px] block break-words leading-tight">{{ $response->response_data['data']['address']['village_town_name'] ?? '' }}</span>
                </div>
                <div>
                    <span class="block text-[8px] font-bold text-gray-400 uppercase tracking-widest mb-0.5">Block
                        Name</span>
                    <span
                        class="text-gray-800 font-bold text-[10px] block break-words leading-tight">{{ $response->response_data['data']['address']['block_name'] ?? '' }}</span>
                </div>
                <div>
                    <span
                        class="block text-[8px] font-bold text-gray-400 uppercase tracking-widest mb-0.5">District</span>
                    <span
                        class="text-gray-800 font-bold text-[10px] block break-words leading-tight">{{ $response->response_data['data']['address']['district'] ?? '' }}</span>
                </div>
                <div>
                    <span
                        class="block text-[8px] font-bold text-gray-400 uppercase tracking-widest mb-0.5">Pincode</span>
                    <span
                        class="text-gray-800 font-bold text-[10px] block break-words leading-tight">{{ $response->response_data['data']['address']['pincode'] ?? '' }}</span>
                </div>
            </div>
        </div>

        <!-- Family Members -->
        <div class="mt-3">
            <h3 class="text-[10px] font-bold text-gray-700 uppercase tracking-widest mb-2">Family Members</h3>
            <div class="overflow-x-auto mb-3">
                <table class="min-w-full bg-white text-[7px] border border-gray-300 rounded">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="px-2 py-1 border-b text-left font-bold text-gray-700">#</th>
                            <th class="px-2 py-1 border-b text-left font-bold text-gray-700">Name (EN/HI)</th>
                            <th class="px-2 py-1 border-b text-left font-bold text-gray-700">Father/Husband (EN/HI)</th>
                            <th class="px-2 py-1 border-b text-left font-bold text-gray-700">Relation</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (isset($response->response_data['data']['member_details_list']))
                            @foreach ($response->response_data['data']['member_details_list'] as $idx => $member)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-2 py-1">{{ $idx + 1 }}</td>
                                    <td class="px-2 py-1">
                                        {{ $member['member_name_en'] ?? '' }} / {{ $member['member_name_hi'] ?? '' }}
                                    </td>
                                    <td class="px-2 py-1">
                                        {{ $member['father_husband_name_en'] ?? '' }} /
                                        {{ $member['father_husband_name_hi'] ?? '' }}
                                    </td>
                                    <td class="px-2 py-1">{{ $member['relationship'] ?? '' }}</td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-auto pt-2 border-t-2 border-gray-800 shrink-0 flex justify-between items-end">

            <div class="w-1/2">
                <p class="text-[9px] text-gray-600 mb-1">Amount in Words: <span class="font-bold text-gray-900 ml-1"
                        id="amtWords">{{ $response->metadata['price_in_words'] ?? '' }}</span></p>
                <div class="text-[7px] text-gray-400 leading-tight">
                    * This is a computer generated receipt, no physical signature required.<br>
                    * Govt portal fees once processed are strictly non-refundable.
                </div>
            </div>

            <div class="w-1/2 flex justify-end gap-6 items-end">
                <div class="text-[9px] text-right w-32 space-y-0.5">
                    <div class="flex justify-between text-gray-600"><span>Service Charge:</span> <span
                            class="font-bold text-gray-800"
                            id="amtBase">₹{{ $response->metadata['price'] ?? '' }}</span></div>
                    <div class="flex justify-between text-gray-600"><span>Conv. Fee:</span> <span
                            class="font-bold text-gray-800">₹0</span></div>
                    <div
                        class="flex justify-between text-sm font-black text-indigo-700 border-t border-gray-300 pt-1 mt-1">
                        <span>Total:</span> <span id="amtTotal">₹{{ $response->metadata['price'] ?? '' }}</span>
                    </div>
                </div>

                <div class="text-center w-24">
                    <div class="border-b border-gray-400 h-6 mb-1"></div>
                    <p class="text-[8px] font-bold text-gray-700">Retailer Sign / Stamp</p>
                </div>
            </div>
        </div>

    </div>

</body>

</html>
