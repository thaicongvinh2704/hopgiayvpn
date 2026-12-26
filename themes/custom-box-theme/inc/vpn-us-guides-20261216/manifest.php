<?php
defined('ABSPATH') || exit;
return json_decode(<<<'VPN_DATA'
[
  {
    "slug": "recreate-packaging-from-sample",
    "title": "Switching Suppliers With Only a Box Sample? What Can You Recreate?",
    "excerpt": "A worn box can support an estimate even if the drawing is lost. See how to hand over a damaged sample, deal with a missing insert and decide what to approve before the next print run.",
    "seo_title": "How to Recreate a Box From a Sample Without a Dieline",
    "meta_description": "Switching suppliers without a dieline? Learn how to recreate a box from a sample, flag damaged dimensions and approve a replacement with the product inside.",
    "focus_keyword": "recreate packaging from an existing sample",
    "category_slug": "supplier-resources",
    "images": [
      {
        "key": "hero",
        "file": "box-sample-handover.webp",
        "role": "featured",
        "title": "Box sample handover without a dieline",
        "alt": "Green carton beside a capped dropper bottle and ruler on a sample table",
        "caption": "A carton and a capped product ready for review.",
        "sha256": "450c1f1c10df9428aece45c8f59aac28fae89971fd900e6b79eba717e5f0f655"
      },
      {
        "key": "views",
        "file": "box-reference-views.webp",
        "role": "inline",
        "title": "Box reference views for a new supplier",
        "alt": "Carton beside the product, empty carton interior and close view of the folded top",
        "caption": "Example views of the product, empty cavity and closure. Add the base and any loose parts to your photo set.",
        "sha256": "4c2bd16e2954cd0e4e9692b41c75914b710589e97271d73d03834a41dcfc79f6"
      },
      {
        "key": "wear",
        "file": "worn-corner-measurement.webp",
        "role": "inline",
        "title": "Distinguishing wear from intended dimensions",
        "alt": "Crushed lower corner of a green carton beside a straightedge",
        "caption": "Record damage separately so the designer can compare the affected edge with an intact one.",
        "sha256": "f08237209244a32d15162e6a230e857157bb4e704731b3d57dcfbc802fe820ba"
      },
      {
        "key": "missing",
        "file": "missing-insert-trial.webp",
        "role": "inline",
        "title": "Testing a proposed bottle support",
        "alt": "A loose bottle and a proposed paper support that centers it below the cap",
        "caption": "Concept sketch of a support to test. Confirm clearance around the cap on the loaded trial.",
        "sha256": "3b2b2b66b2ba7f8650fb1102651cd9ba28ff0b78cd3cf2ef62cee3e7f2a73fee"
      },
      {
        "key": "compare",
        "file": "box-sample-review-record.webp",
        "role": "inline",
        "title": "Replacement carton review record",
        "alt": "Review checklist linking display fit, cap clearance and color to separate sample checks",
        "caption": "Record a decision for each requirement. A successful fit check leaves the finish open for review.",
        "sha256": "f0d531e9d33bd495eb9c51a54689a52328d7c1c63ddc3fcda715ddf3d708dafa"
      }
    ]
  },
  {
    "slug": "3pl-carton-label-packing-list",
    "title": "Does Your Carton Label Match the Packing List Your U.S. 3PL Expects?",
    "excerpt": "Six cartons can produce seven packing list rows. Follow a shipment of two printed bag designs from the factory to the receiving desk and see when the last carton needs to stay separate.",
    "seo_title": "3PL Carton Labels and Packing Lists for U.S. Warehouses",
    "meta_description": "Check U.S. 3PL carton labeling requirements with a 600-bag example. Match carton IDs to packing list rows and compare separate and mixed-SKU shipments.",
    "focus_keyword": "3PL carton labeling requirements",
    "category_slug": "supplier-resources",
    "images": [
      {
        "key": "hero",
        "file": "3pl-carton-labels.webp",
        "role": "featured",
        "title": "3PL carton labels and packing lists",
        "alt": "Example case C06 beside bundled paper bags and a packing sheet",
        "caption": "A simplified case ID for the worked example.",
        "sha256": "67388ddbd53cfc22b7b155c26a5b7f9dad1b396592491be83938046eb33dce86"
      },
      {
        "key": "labels",
        "file": "three-label-roles.webp",
        "role": "inline",
        "title": "Which label does the warehouse need?",
        "alt": "Carrier, warehouse and retail labels identify destination, inbound case and product respectively",
        "caption": "These examples show what each label identifies. Obtain the actual format from the warehouse.",
        "sha256": "0a51470adf2a0dfa3b8c2b12a70a4fa9518943d9dd2dc68d22cb411424572561"
      },
      {
        "key": "separate",
        "file": "single-sku-seven-cartons.webp",
        "role": "inline",
        "title": "Seven cartons with separate SKUs",
        "alt": "Four full A cartons, one half carton of A, one full carton of B and one half carton of B",
        "caption": "Single-SKU plan. C05 holds 50 A and C07 holds 50 B.",
        "sha256": "2348707850714790c7c8e67e2b817d52c26ac418df29579a41cbcb99dcc841bf"
      },
      {
        "key": "mixed",
        "file": "mixed-sku-six-cartons.webp",
        "role": "inline",
        "title": "Six cartons after approval to mix designs",
        "alt": "Four full A cartons, one full B carton and a mixed C06 with 50 of each design",
        "caption": "Alternative plan with permission to mix. C06 holds two separately identified bundles of each design.",
        "sha256": "6f27465dfaad76b32bd09edf70740a417ffb4fede16624e7b7a180e8d6ae76e8"
      },
      {
        "key": "reconcile",
        "file": "packing-list-count-check.webp",
        "role": "inline",
        "title": "Carton ID and packing list reconciliation",
        "alt": "Two C06 entries account for 100 bags in one carton, giving seven rows for six cases overall",
        "caption": "Check the two C06 rows separately by design, then count the carton once for the delivery.",
        "sha256": "47563fb9e8ea75bb31e7e203026c4a081ed9d033379ebb75111d88b631362b84"
      }
    ]
  },
  {
    "slug": "packaging-overruns-underruns",
    "title": "What If Your Box Order Is Short on One SKU and Over on Another?",
    "excerpt": "An order can arrive in full and still leave one product short. Work through a two-design example and see which count matters for delivery, packing and payment.",
    "seo_title": "Packaging Overruns and Underruns by SKU Explained",
    "meta_description": "Check packaging overruns and underruns by SKU. See how a 10,000-box delivery can leave one design short and what to confirm before accepting the invoice.",
    "focus_keyword": "packaging overruns and underruns",
    "category_slug": "supplier-resources",
    "images": [
      {
        "key": "hero",
        "file": "box-order-variance.webp",
        "role": "featured",
        "title": "Print overruns and underruns by design",
        "alt": "Two bundles of flattened blue and gold cartons beside a count sheet",
        "caption": "Two artwork versions need separate counts.",
        "sha256": "2415e025a4307e3c70bff393bb8c43fd78abe461431f83692fc362313e372c7b"
      },
      {
        "key": "stacks",
        "file": "separate-carton-designs.webp",
        "role": "inline",
        "title": "Counting finished cartons by design",
        "alt": "A worker records counts beside separate blue and gold carton samples",
        "caption": "Identify each design before counting bundles. The carton colors stand for two separate SKUs in the example.",
        "sha256": "53da6f3d736b9b8d96c487b6a1579988ca8b277083202f016f879306d9cda523"
      },
      {
        "key": "range",
        "file": "design-quantity-ranges.webp",
        "role": "inline",
        "title": "Checking a four percent allowance",
        "alt": "Design A at 6,200 falls inside its example range. Design B at 3,800 falls below 3,840.",
        "caption": "The shaded ranges use a hypothetical allowance of 4% in each direction, calculated separately for each design.",
        "sha256": "eb0a22d52e5305eef9d0a05a9fbd9bb90fb30280ae24eef296d09cc03f68eded"
      },
      {
        "key": "gap",
        "file": "two-shortage-targets.webp",
        "role": "inline",
        "title": "Two ways to measure the shortage",
        "alt": "Forty boxes reach the agreed floor while 200 are needed to meet the launch plan",
        "caption": "Ask which gap a proposed makeup run will close.",
        "sha256": "baa4c46724909ba4528bbd5236d015b6c05d1ea085302bb3867fea334285b188"
      },
      {
        "key": "invoice",
        "file": "invoice-mix-example.webp",
        "role": "inline",
        "title": "How the design mix changes the invoice",
        "alt": "Two hundred additional A cartons add $80 while 200 fewer B cartons remove $110",
        "caption": "Illustrative prices for accepted units. The same total quantity can produce a different invoice.",
        "sha256": "5a7db54a7cb4e756d45e64c0a28073e5d08044c678b28abdefce27b9c3ef5b12"
      }
    ]
  },
  {
    "slug": "upc-not-scanning-folded-carton",
    "title": "Why Does the UPC Scan on the Flat Sheet but Fail on the Finished Carton?",
    "excerpt": "A UPC that works on a flat sheet can become unreliable after folding or filling. Here’s how to narrow down the cause and give your printer a result they can reproduce.",
    "seo_title": "Why a UPC Scans Flat but Fails on a Folded Carton",
    "meta_description": "Does your UPC scan on paper but fail on the finished carton? Compare print, coating and folding stages to find what changed and when to request verification.",
    "focus_keyword": "UPC barcode not scanning on packaging",
    "category_slug": "packaging-quality-control",
    "images": [
      {
        "key": "hero",
        "file": "upc-folding-carton-check.webp",
        "role": "featured",
        "title": "UPC checks on a finished carton",
        "alt": "A scanner beside a mint carton and an unfolded paperboard blank",
        "caption": "A sample setup for comparing a flat blank with a finished pack.",
        "sha256": "49e681a8fb7dbf72a8603f8ab8324cc84bb3cd2441c96609b142675f8c8654d0"
      },
      {
        "key": "triage",
        "file": "checkout-read-triage.webp",
        "role": "inline",
        "title": "Interpreting a checkout scan",
        "alt": "First checks for no data, unexpected digits or a correct item identifier that the store cannot match",
        "caption": "Record the actual reader output before assigning the issue to the printer or retailer.",
        "sha256": "13456e36c1469df00ed9c33028df3c4b59fa6c4a7c2d2fe6775dc6b9f3e81e3a"
      },
      {
        "key": "pair",
        "file": "flat-formed-carton-pair.webp",
        "role": "inline",
        "title": "Flat and folded sample comparison",
        "alt": "Two mint carton samples beside a handheld reader, one flat and one assembled",
        "caption": "Example comparison setup. Use the same approved identifier and revision for the physical test. The pictured codes are illustrative.",
        "sha256": "e98e50c630b43e534f2e5e98b9a95170075301fdc76ecdf4a804fa4b46b654c4"
      },
      {
        "key": "zones",
        "file": "fold-and-clear-space.webp",
        "role": "inline",
        "title": "How a crease can affect the clear area",
        "alt": "A dotted fold line falls outside the clear area on the left and crosses the margin on the right",
        "caption": "The shaded areas show the quiet zones. The sketch is schematic and does not specify production dimensions.",
        "sha256": "f110dcec8183efa8447ed88e37756a983ddde9da467c9f20b2aa51d15f090c86"
      },
      {
        "key": "verify",
        "file": "reader-vs-verifier.webp",
        "role": "inline",
        "title": "Scanner output and verifier grades",
        "alt": "A reader decodes an item number while a verifier measures print quality and reports a grade",
        "caption": "A verification report should identify the sample and surface finish that were evaluated.",
        "sha256": "9d9bb1cdad22088af9fe560823be088730c7193dbe2eb379beed01ab432b53bc"
      }
    ]
  },
  {
    "slug": "packaging-artwork-changeover-inventory",
    "title": "When Should You Switch Packaging Artwork if Old Boxes and Inserts Remain?",
    "excerpt": "You have 1,200 boxes, 950 inserts and a new design waiting to print. Find out how many sets you can still pack and which order should use the new artwork.",
    "seo_title": "Packaging Artwork Changes When Old Boxes Are Still in Stock",
    "meta_description": "Plan a packaging artwork changeover with old boxes and inserts in stock. Count usable sets, check which revisions fit and identify the first order to switch.",
    "focus_keyword": "packaging artwork changeover inventory",
    "category_slug": "supplier-resources",
    "images": [
      {
        "key": "hero",
        "file": "box-insert-changeover.webp",
        "role": "featured",
        "title": "Switching printed box revisions",
        "alt": "Terracotta and blush cosmetic boxes with removable paperboard inserts",
        "caption": "A change of color can coincide with a change in insert fit.",
        "sha256": "3add3bc3ee33a1b7dd2b1d003d04f9c27ab5509f2e34ec2709a14095e2bd17b7"
      },
      {
        "key": "stock",
        "file": "loose-boxes-and-inserts.webp",
        "role": "inline",
        "title": "Count loose components separately",
        "alt": "Terracotta boxes and ivory paperboard inserts at a cosmetic packaging station",
        "caption": "Keep loose parts and assembled sets on separate count lines so each component is counted once.",
        "sha256": "bb2f9f7ad883f330cb90c1efd2417e7526ae4188554d6de71d942160f2d7d7a2"
      },
      {
        "key": "sets",
        "file": "usable-component-count.webp",
        "role": "inline",
        "title": "Calculating usable cosmetic sets",
        "alt": "The 800 available inserts support 800 complete sets from 1,050 free boxes, leaving 250 boxes",
        "caption": "The insert is the limiting part after subtracting the 150 reservations from each component.",
        "sha256": "7c18cca953de880dc663e4f08aef7d96c41c4a53e3fb526ccf606edb7db03355"
      },
      {
        "key": "matrix",
        "file": "pairing-approval-matrix.webp",
        "role": "inline",
        "title": "Example box and insert compatibility matrix",
        "alt": "Box B1 with I1 is reserved for old orders, B2 with I2 for new ones and both cross-pairings need a decision",
        "caption": "Example only. Check the intended product and packaging together before releasing a different pairing.",
        "sha256": "22d5f74ac038b156da67955313492b3f1e7fb7f5879e167c23542e1e4bd86b55"
      },
      {
        "key": "orders",
        "file": "first-revised-order.webp",
        "role": "inline",
        "title": "First order with the replacement design",
        "alt": "Orders 418 and 419 use the last 800 old sets. Order 420 needs 250 new sets.",
        "caption": "Tie the release instruction to the order number and both component revisions.",
        "sha256": "680168dc7d1b902eb1f69cbe2e23589826a5abf8856188b83ca75c5a635a602d"
      }
    ]
  }
]
VPN_DATA
, true);
