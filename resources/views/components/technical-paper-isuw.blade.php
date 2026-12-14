@extends('master')
@section('content')
<style>
        body {
            font-family: Arial, sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
        }

        .themes-table-wrap {
          overflow-x: auto;
          margin-top: 10px;
        }

        .themes-table {
          width: 100%;
          border-collapse: collapse;
          border: 1px solid #00000a;
          background-color: #ffffff;
          margin: 0;
        }

        .themes-table thead th {
          background-color: #198754;
          color: #000000;
          border: 1px solid #00000a;
          padding: 10px;
          text-align: center;
          font-weight: 700;
        }

        .themes-table td {
          border: 1px solid #00000a;
          padding: 10px;
          vertical-align: top;
          line-height: 1.6;
          background-color: #ffffff;
        }

        .themes-table .sr-no {
          width: 90px;
          text-align: center;
          font-weight: 600;
          background-color: #ffffff;
        }

        .themes-table .theme-title {
          font-weight: 700;
          color: #000000;
          margin-bottom: 2px;
        }

        .themes-table .theme-focus-text {
          margin: 0;
          font-weight: 400;
        }

        @media (max-width: 768px) {
          .themes-table {
            min-width: 720px;
          }
        }
    </style>
 <div class="container">
 <div class="row justify-content-left ">
<p></p>
<div class="k_cheading">
    <h1>THE ENERGY SINGULARITY SUMMIT (TESS)<br/><span class="k_greencolor">TECHNICAL PAPERS</span></h1>
		<img src="/public/uploads/images/kborder_bottom.PNG" alt=""> 
	</div>
<!--	<p><b><marqee>We thank all the Authors for the overwhelming response for your Technical Paper Abstract Submission. As the number of Technical Papers Abstracts received is very high, we shall be announcing the results for the next round of Full Paper Submission by 15th November 2023.</marqee></b></p>
   --> 
<div class="accordion accordion-flush" id="technicalPapersAccordion">
  <div class="accordion-item">
    <h2 class="accordion-header" id="flush-headingOne">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapsewinners" aria-expanded="false" aria-controls="flush-collapsewinners">
       <H4 style="color: green;"><strong>Call for Technical Papers Abstracts</strong></style></H4>
      </button>
    </h2>
    <div id="flush-collapsewinners" class="accordion-collapse collapse" aria-labelledby="flush-headingOne" data-bs-parent="#technicalPapersAccordion">
      <div class="accordion-body">
          <h3 style="color:green; text-align:center;">Call for Technical Papers: Abstracts</h3>

          <h4 style="color:green; text-align:center;">The Energy Singularity Summit (TESS) 2027</h4>
          <h4 style="text-align:center;">Last date for Abstract Submission: 30th September 2026</h4>
          <p style="text-align:center; margin-bottom: 8px;"><b>Abstract Submission for TESS 2027:</b> <a href="https://bit.ly/4ztWLWr" target="_blank" style="color:#0d6efd; text-decoration:underline; font-weight:600;">Submit Abstract</a></p>

          <p style="text-align:justify !important">From India Smart Utility Week (ISUW) to The Energy Singularity Summit (TESS), the journey continues into a new era of energy and technology convergence. Building on 12 successful editions of ISUW conducted by the India Smart Grid Forum (ISGF) since 2015, TESS 2027 brings together the worlds of intelligent energy systems and artificial intelligence to explore the technologies, innovations and solutions shaping the future of energy. The summit will focus on the transformation towards self-optimising, decarbonised, flexible and resilient energy systems capable of meeting the demands of an increasingly AI-driven world.</p>

          <p  style="text-align:justify !important">TESS 2027 is pleased to invite subject matter experts to submit abstracts for technical papers on the below-mentioned themes. The technical papers presentation will be part of The Energy Singularity Summit (TESS) 2027, an international conference and exhibition scheduled from 05 – 10 April, 2027. For details about the event, please visit <a href="https://www.energysingularitysummit.com" target="_blank" style="color:#0d6efd; text-decoration:underline;">www.energysingularitysummit.com</a></p>

      </div>
    </div>
  </div>

  <div class="accordion-item">
    <h2 class="accordion-header" id="flush-heading-themes" style="margin-top: 12px;">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse-themes" aria-expanded="false" aria-controls="flush-collapse-themes">
        <H4 style="color: green;"><strong>Themes of Technical Papers</strong></H4>
      </button>
    </h2>
    <div id="flush-collapse-themes" class="accordion-collapse collapse" aria-labelledby="flush-heading-themes" data-bs-parent="#technicalPapersAccordion">
      <div class="accordion-body">
          <div class="themes-table-wrap">
            <table class="themes-table" aria-label="Themes of Technical Papers">
              <thead>
                <tr>
                  <th>S. No*</th>
                  <th>Theme</th>
                </tr>
              </thead>
              <tbody>
                <tr><td class="sr-no">1</td><td><div class="theme-title">AI and Digital Superintelligence for Grid Management</div><p class="theme-focus-text">Demand Forecasting, Autonomous Grid Control, Digital Twins and Predictive Maintenance</p></td></tr>
                <tr><td class="sr-no">2</td><td><div class="theme-title">Smart Microgrids and Resilient Power Systems</div><p class="theme-focus-text">For Critical Infrastructure and AI</p></td></tr>
                <tr><td class="sr-no">3</td><td><div class="theme-title">Demand-Side Flexibility</div><p class="theme-focus-text">Smart Meters, Time-of-Use (TOU) Tariffs, Vehicle-to-Grid (V2G) and AI-Managed Smart Buildings and Campuses</p></td></tr>
                <tr><td class="sr-no">4</td><td><div class="theme-title">The Cooling Challenge</div><p class="theme-focus-text">Cooling as a Service through District Cooling Systems (DCS) and Enhanced Flexibility for the Distribution Grid</p></td></tr>
                <tr><td class="sr-no">5</td><td><div class="theme-title">New Architecture and Control Systems for the Green Grid</div><p class="theme-focus-text">With Multidirectional Power Flows</p></td></tr>
                <tr><td class="sr-no">6</td><td><div class="theme-title">Digital Energy Grids</div><p class="theme-focus-text">Where Customers (and Smart Appliance/EV/Drone/Robot) can Buy Electricity from the Greenest and Cheapest Source through P2P Transactions</p></td></tr>
                <tr><td class="sr-no">7</td><td><div class="theme-title">New Loads and New Customers</div><p class="theme-focus-text">GW Scale AI Data Centres, MW Scale EV Charging Stations, Billions of Humanoid Robots and Trillions of AI Agents</p></td></tr>
                <tr><td class="sr-no">8</td><td><div class="theme-title">Grid-Scale and Long-Duration Energy Storage</div><p class="theme-focus-text">LFP Batteries, Pumped Hydro, Flow Batteries, Thermal Storage, Iron-Air and Gravity-Based Energy Storage Technologies</p></td></tr>
                <tr><td class="sr-no">9</td><td><div class="theme-title">Nuclear Renaissance</div><p class="theme-focus-text">Small Modular Reactors (SMRs) for Firm, Dispatchable, Carbon-Free Power</p></td></tr>
                <tr><td class="sr-no">10</td><td><div class="theme-title">Offshore and Floating Wind</div><p class="theme-focus-text">Unlocking New Resource Frontiers</p></td></tr>
                <tr><td class="sr-no">11</td><td><div class="theme-title">Green Hydrogen</div><p class="theme-focus-text">Long-Duration Storage and Decarbonisation of Hard-to-Abate Industries</p></td></tr>
                <tr><td class="sr-no">12</td><td><div class="theme-title">Enabling Policies, Regulations and Skilled Workforce</div><p class="theme-focus-text">With Gender Balance for the Energy Singularity Era</p></td></tr>
                <tr><td class="sr-no">13</td><td><div class="theme-title">“Everything to the Grid” Energy Systems</div><p class="theme-focus-text">For the “Reimagined Grid”</p></td></tr>
                <tr><td class="sr-no">14</td><td><div class="theme-title">Advanced Transmission Infrastructure</div><p class="theme-focus-text">HVDC, FACTS, Grid-Forming Inverters and Superconducting Cables</p></td></tr>
                <tr><td class="sr-no">15</td><td><div class="theme-title">Powering Data Centres</div><p class="theme-focus-text">On Land, in Orbit and under the Sea</p></td></tr>
                <tr><td class="sr-no">16</td><td><div class="theme-title">Electric Mobility Frontiers</div><p class="theme-focus-text">Wired and Wireless Charging of EVs, Drones, Humanoid Robots and Flying Cars</p></td></tr>
                <tr><td class="sr-no">17</td><td><div class="theme-title">Agentic AI-Based VPP-ESS Interconnections</div><p class="theme-focus-text">Grid Flexibility through VPP-ESS Interconnections</p></td></tr>
                <tr><td class="sr-no">18</td><td><div class="theme-title">Room-Temperature Superconductors</div><p class="theme-focus-text">AI-Driven Materials Discovery</p></td></tr>
                <tr><td class="sr-no">19</td><td><div class="theme-title">Next-Generation Solar</div><p class="theme-focus-text">Perovskites, Bifacial Modules and Agrivoltaics</p></td></tr>
                <tr><td class="sr-no">20</td><td><div class="theme-title">Nuclear Fusion</div><p class="theme-focus-text">AI-Accelerated Path to Commercial Fusion Power</p></td></tr>
                <tr><td class="sr-no">21</td><td><div class="theme-title">Advanced Power Electronics</div><p class="theme-focus-text">Wide-Bandgap Semiconductors (SiC and GaN) for a More Efficient Energy Conversion Chain</p></td></tr>
                <tr><td class="sr-no">22</td><td><div class="theme-title">Quantum Technologies and Quantum Algorithms</div><p class="theme-focus-text">For Power Flow Control and Optimization in Real-Time</p></td></tr>
                <tr><td class="sr-no">23</td><td><div class="theme-title">Nature-Inspired and Synthetic Energy Systems</div><p class="theme-focus-text">Biomimicry and Artificial Photosynthesis</p></td></tr>
                <tr><td class="sr-no">24</td><td><div class="theme-title">Cyber Security</div><p class="theme-focus-text">Quantum Safe and Lattice-Based Cryptography</p></td></tr>
                <tr><td class="sr-no">25</td><td><div class="theme-title">Emerging Space Technologies</div><p class="theme-focus-text">Architecture and Energy Systems for Colonising the Moon and Mars, and the Autonomous and Zero Pollution Mobility</p></td></tr>
                <tr><td class="sr-no">26</td><td><div class="theme-title">Mobility and Transport Transformation</div><p class="theme-focus-text">Autonomous and Zero Emission Vehicles</p></td></tr>
              </tbody>
            </table>
          </div>
      </div>
    </div>
  </div>

  <div class="accordion-item">
    <h2 class="accordion-header" id="flush-heading-guidelines" style="margin-top: 12px;">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse-guidelines" aria-expanded="false" aria-controls="flush-collapse-guidelines">
        <H4 style="color: green;"><strong>Guidelines For Submission Of Technical Paper Abstracts</strong></H4>
      </button>
    </h2>
    <div id="flush-collapse-guidelines" class="accordion-collapse collapse" aria-labelledby="flush-heading-guidelines" data-bs-parent="#technicalPapersAccordion">
      <div class="accordion-body">
          <div id="technical-paper-guidelines" style="margin-top: 10px;">
              <p style="margin-bottom: 18px;">To submit the abstract for THE ENERGY SINGULARITY SUMMIT 2027, please visit the following link: <a href="https://docs.google.com/forms/d/e/1FAIpQLSd0m6CSpMXdxyCvZCNfmhIP4hZt1FA7RunnWig-KvZTqX_Prw/viewform?usp=dialog" target="_blank" style="color:#0d6efd; text-decoration:underline; font-weight:600;">Submit Technical Paper Abstract</a></p>

              <ul style="margin-left: 20px; padding-left: 20px; line-height: 1.8;">
                  <li>Utility Experts and Researchers on Smart Grid Technologies are Eligible to Submit Technical Papers</li>
                  <li>There is <strong>NO FEE</strong> for submission of Technical Paper Abstracts for TESS 2027</li>
                  <li>Abstract of paper: Max 250 words to be submitted with this application no later than 30th September 2026</li>
                  <li>Shortlisted Paper Abstracts will be announced by 21st October 2026 for Full Paper Submission</li>
                  <li>Full Paper: Authors of shortlisted papers will be required to submit the full paper in IEEE paper format by 20th November, 2026 | Max: 4 pages / 1000 Words | Download the format from the following: <a href="https://docs.google.com/document/d/11IJQoLsK9_XN20KCUHlzgsDQRPkJBy0c/edit?usp=sharing&ouid=103484490277585705632&rtpof=true&sd=true" target="_blank" style="color:#0d6efd; text-decoration:underline;font-weight:bold">Download Paper Format</a></li>
                  <li>Shortlisted Papers will be announced by 15th December 2026</li>
                  <li>Papers deemed purely commercial in nature will not be selected</li>
                  <li>No change in topic/title of Abstract or full paper submission will be allowed after submission</li>
                  <li>Those whose name is mentioned as the primary author will only be allowed to make the presentation during TESS 2027; co-authors will be allowed in special cases</li>
                  <li>File name should not be more than 10 words</li>
                  <li>Add Theme + title + your name during Abstract submission</li>
              </ul>

              <p>For queries, email us at: <a href="mailto:tp@isuw.in">tp@isuw.in</a></p>
          </div>
      </div>
    </div>
  </div>
</div>
	  
<p align="center" style="line-height: 108%; margin-bottom: 0.11in"></p>

<div class="accordion accordion-flush" id="juryAccordion">
  <div class="accordion-item">
    <h2 class="accordion-header" id="flush-headingOneJury">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapsesix" aria-expanded="false" aria-controls="flush-collapsesix">
        <H4 style="color: green;"><strong>Esteemed Jury Members of Technical Papers 2027</strong></H4>
      </button>
    </h2>
    <div id="flush-collapsesix" class="accordion-collapse collapse" aria-labelledby="flush-headingOneJury" data-bs-parent="#juryAccordion">
      <div class="accordion-body">
        <TABLE>
          <COL WIDTH=76*>
          <COL WIDTH=180*>
          <TR>
            <TD WIDTH=30% BGCOLOR="#ed7d31"; STYLE="border-top: 1px solid #ed7d31; border-bottom: 1.50pt solid #ed7d31; border-left: 1.50pt solid #ed7d31; border-right: none; padding-top: 0.1in; padding-bottom: 0.1in; padding-left: 0.1in; padding-right: 0in">
              <P ALIGN=JUSTIFY STYLE="margin-left: 0.1in; margin-right: 0.1in; margin-top: 0.1in">
                &nbsp;<FONT COLOR="#ffffff"><FONT ><B>Jury Panel</B></FONT></FONT>
              </P>
            </TD>
            <TD WIDTH=70% BGCOLOR="#ed7d31"; STYLE="border-top: 1px solid #ed7d31; border-bottom: 1.50pt solid #ed7d31; border-left: 1.50pt solid #ed7d31; border-right: 1px solid #ed7d31; padding: 0.1in">
              <P ALIGN=JUSTIFY STYLE="margin-left: 0.1in; margin-right: 0.1in; margin-top: 0.1in">
                <FONT COLOR="#ffffff"><FONT ><B>Brief Profile of Jury Panel</B></FONT></FONT>
              </P>
            </TD>
          </TR>
          
          <!-- Anjuli Chandra - Updated from 2026 document -->
          <TR>
            <TD WIDTH=30% VALIGN=TOP STYLE="border-top: none; border-bottom: 1.50pt solid #ed7d31; border-left: 1.50pt solid #ed7d31; border-right: none; padding-top: 0in; padding-bottom: 0.1in; padding-left: 0.1in; padding-right: 0in">
              <P ALIGN=JUSTIFY STYLE="margin-bottom: 0.11in"><IMG SRC="http://www.isuw.in/public/uploads/images/anjuli.PNG" NAME="Picture 2" ALIGN=BOTTOM WIDTH=190 HEIGHT=200 BORDER=0></P>
              <P><FONT ><B>Anjuli Chandra, Former Member, Punjab State Electricity Regulatory Commission (PSERC)</B></FONT></P>
            </TD>
            <TD WIDTH=70% STYLE="border-top: none; border-bottom: 1.50pt solid #ed7d31; border-left: 1.50pt solid #ed7d31; border-right: 1px solid #ed7d31; padding-top: 0in; padding-bottom: 0.1in; padding-left: 0.1in; padding-right: 0.1in">
              <P ALIGN=JUSTIFY STYLE="margin-bottom: 0.11in"><FONT > 
                Anjuli Chandra, former member, Punjab State Electricity Regulatory Commission (PSERC), brings to the table four decades of experience in the power sector. Her areas of expertise include distribution and transmission network planning, formulating standards, devising regulatory frameworks and load forecasting. Prior to joining PSERC, Chandra was principal chief engineer at the Central Electricity Authority (CEA), where she was responsible for power survey and load forecasting, power system monitoring, project appraisal and distribution planning and development. She has also served as executive director, tariff and engineering, at the Delhi Electricity Regulatory Commission.
              </FONT></P>
            </TD>
          </TR>
          
          <!-- Dr. Faruk Kazi - Updated from 2026 document -->
          <TR>
            <TD WIDTH=30% VALIGN=TOP STYLE="border-top: none; border-bottom: 1.50pt solid #ed7d31; border-left: 1.50pt solid #ed7d31; border-right: none; padding-top: 0in; padding-bottom: 0.1in; padding-left: 0.1in; padding-right: 0in">
              <P ALIGN=JUSTIFY STYLE="margin-bottom: 0.11in"><IMG SRC="http://www.isuw.in/public/uploads/images/faruk.PNG" NAME="Picture 6" ALIGN=BOTTOM WIDTH=170 HEIGHT=179 BORDER=0></P>
              <P><FONT ><B>Dr. Faruk Kazi --- Chair, ISGF Working Group on Digital Architecture & Cyber Security; Professor & Dean (R&D), VJTI, Mumbai</B></FONT></P>
            </TD>
            <TD WIDTH=70% STYLE="border-top: none; border-bottom: 1.50pt solid #ed7d31; border-left: 1.50pt solid #ed7d31; border-right: 1px solid #ed7d31; padding-top: 0in; padding-bottom: 0.1in; padding-left: 0.1in; padding-right: 0.1in">
              <P ALIGN=JUSTIFY><FONT >
                Dr. Faruk Kazi received his Ph.D. in Systems and Control Engineering from IIT Bombay in 2009. He is currently Professor and Dean (R&D) at VJTI, Mumbai. His work focuses on cyber-physical systems, critical infrastructure protection, and cybersecurity for SCADA, Industrial Control Systems (ICS), and Operational Technology (OT). He serves as Chair of Working Group-3 (Digital Architecture and Cyber Security) of the India Smart Grid Forum (ISGF), a PPP initiative of the Ministry of Power, Government of India, and is a consultant with Tata Consulting Engineers for Smart Grid projects. Dr. Kazi has been a visiting scholar at EPFL, Switzerland, and Tufts University, USA, has delivered invited talks globally, and has published over 90 research papers with funding support from ISRO, BARC, DRDO, and DST.
              </FONT></P>
            </TD>
          </TR>
          
          <!-- Ravi Seethapathy - New from 2026 document -->
          <TR>
            <TD WIDTH=30% VALIGN=TOP STYLE="border-top: none; border-bottom: 1.50pt solid #ed7d31; border-left: 1.50pt solid #ed7d31; border-right: none; padding-top: 0in; padding-bottom: 0.1in; padding-left: 0.1in; padding-right: 0in">
              <P ALIGN=JUSTIFY STYLE="margin-bottom: 0.11in"><IMG SRC="http://www.isuw.in/public/uploads/images/ravi.PNG" NAME="Picture 5" ALIGN=BOTTOM WIDTH=190 HEIGHT=220 BORDER=0></P>
              <P><FONT ><B>Ravi Seethapathy, Executive Chairman of Biosirus Inc., Canada and Advisor, India Smart Grid Forum</B></FONT></P>
            </TD>
            <TD WIDTH=70% STYLE="border-top: none; border-bottom: 1.50pt solid #ed7d31; border-left: 1.50pt solid #ed7d31; border-right: 1px solid #ed7d31; padding-top: 0in; padding-bottom: 0.1in; padding-left: 0.1in; padding-right: 0.1in">
              <P ALIGN=JUSTIFY STYLE="margin-bottom: 0.11in"><FONT > 
                Ravi Seethapathy, is Executive Chairman of Biosirus Inc., Canada and a Corporate Director of Larsen & Toubro's - Power Transmission & Distribution (IC), India. He also serves as the "Ambassador for the Americas", for the Global Smart Energy Federation, USA, and as an Advisor to the India Smart Grid Forum. With over 35+ years of experience in the Energy and Power Systems area in Canada, he mentors several utilities and companies in their technology development. His is active in several IEC, CSA, GSEF, ISGF technical committees, in the areas of sustainable energy, transportation, energy storage, microgrid and e-mobility. He is an invited speaker internationally and has co-authored over 50 technical papers and 50 published articles. His former Corporate Directorships include Toronto Atmospheric Fund, Smart Grid Canada, Ryerson University, TV Ontario, Scarborough Hospital, and as Chairs of Engineers Without Borders Canada, Canadian Club of Toronto, and Indo-Canada Chamber of Commerce.
              </FONT></P>
            </TD>
          </TR>
          
          <!-- Mr. Reji Kumar Pillai - Updated from 2026 document -->
          <TR>
            <TD WIDTH=30% VALIGN=TOP STYLE="border-top: none; border-bottom: 1.50pt solid #ed7d31; border-left: 1.50pt solid #ed7d31; border-right: none; padding-top: 0in; padding-bottom: 0.1in; padding-left: 0.1in; padding-right: 0in">
              <P ALIGN=JUSTIFY STYLE="margin-bottom: 0.11in"><IMG SRC="http://www.isuw.in/public/uploads/images/reji.PNG" NAME="Picture 2" ALIGN=BOTTOM WIDTH=190 HEIGHT=220 BORDER=0></P>
              <P><FONT ><B>Mr. Reji Kumar Pillai, President -- India Smart Grid Forum, Chairman - Global Smart Energy Federation</B></FONT></P>
            </TD>
            <TD WIDTH=70% STYLE="border-top: none; border-bottom: 1.50pt solid #ed7d31; border-left: 1.50pt solid #ed7d31; border-right: 1px solid #ed7d31; padding-top: 0in; padding-bottom: 0.1in; padding-left: 0.1in; padding-right: 0.1in">
              <P ALIGN=JUSTIFY STYLE="margin-bottom: 0.11in"><FONT > 
                Reji has been President of the India Smart Grid Forum since its inception in 2011 and Chairman of the Global Smart Energy Federation (GSEF) since November 2016. He is an internationally renowned expert with nearly four decades of experience across the electricity value chain. He leads efforts to modernize electric grids and expand access to clean, reliable, and affordable electricity, while advocating for the "Right to Electricity Act." Reji has played a key role in advancing renewable energy, smart grids, electric mobility, energy storage, and digitalization in India. His current work spans grid-integrated vehicles, smart cities, AI applications for utilities, and regional grid interconnections in Asia. He advises the Arab Renewable Energy Commission and collaborates closely with APUA and ISGAN. He has worked with NTPC, IBM, and as a consultant to ADB, World Bank, and USAID, and is a sought-after international keynote speaker.
              </FONT></P>
            </TD>
          </TR>
          
          <!-- Ashok Kumar Rajput - New from 2026 document -->
          <TR>
            <TD WIDTH=30% VALIGN=TOP STYLE="border-top: none; border-bottom: 1.50pt solid #ed7d31; border-left: 1.50pt solid #ed7d31; border-right: none; padding-top: 0in; padding-bottom: 0.1in; padding-left: 0.1in; padding-right: 0in">
              <P ALIGN=JUSTIFY STYLE="margin-bottom: 0.11in"><IMG SRC="images/2026/Ashokrajput.jpg" NAME="Picture 2" ALIGN=BOTTOM WIDTH=190 HEIGHT=220 BORDER=0></P>
              <P><FONT ><B>Ashok Kumar Rajput, Member (Power System), Central Electricity Authority, GoI</B></FONT></P>
            </TD>
            <TD WIDTH=70% STYLE="border-top: none; border-bottom: 1.50pt solid #ed7d31; border-left: 1.50pt solid #ed7d31; border-right: 1px solid #ed7d31; padding-top: 0in; padding-bottom: 0.1in; padding-left: 0.1in; padding-right: 0.1in">
              <P ALIGN=JUSTIFY STYLE="margin-bottom: 0.11in"><FONT > 
                Shri Ashok Kumar Rajput served as Member (Power Systems) and Ex-Officio Additional Secretary to the Government of India at the Central Electricity Authority (CEA), Ministry of Power from 15 November 2022 until his superannuation on 28 February 2025. A 1986-batch officer of the Central Power Engineering Services, he joined CEA in 1988. He holds a B.Tech in Electrical Engineering from GBPUA&T, Pantnagar, and an M.Tech in Power Systems from IIT Delhi. With nearly four decades in the power sector, he made significant contributions to transmission planning, distribution reforms, smart meters, renewable energy integration, and grid modernization. He played a key role in REMCs, transformer quality control orders, e-mobility, hydrogen economy initiatives, and the Great Indian Bustard (GIB) expert committee on underground lines. He has authored several technical papers and publications in English and Hindi.
              </FONT></P>
            </TD>
          </TR>
          
          <!-- N Murugesan - New from 2026 document -->
          <TR>
            <TD WIDTH=30% VALIGN=TOP STYLE="border-top: none; border-bottom: 1.50pt solid #ed7d31; border-left: 1.50pt solid #ed7d31; border-right: none; padding-top: 0in; padding-bottom: 0.1in; padding-left: 0.1in; padding-right: 0in">
              <P ALIGN=JUSTIFY STYLE="margin-bottom: 0.11in"><IMG SRC="images/2026/NMurugesan.jpg" NAME="Picture 2" ALIGN=BOTTOM WIDTH=190 HEIGHT=220 BORDER=0></P>
              <P><FONT ><B>N Murugesan, Former Director General, Central Power Research Institute</B></FONT></P>
            </TD>
            <TD WIDTH=70% STYLE="border-top: none; border-bottom: 1.50pt solid #ed7d31; border-left: 1.50pt solid #ed7d31; border-right: 1px solid #ed7d31; padding-top: 0in; padding-bottom: 0.1in; padding-left: 0.1in; padding-right: 0.1in">
              <P ALIGN=JUSTIFY STYLE="margin-bottom: 0.11in"><FONT > 
                N. Murugesan has over 40 years of experience in Power Systems, Transmission & Distribution, Substation and Distribution Automation, Smart Grids, AMI, Smart Meters, and power system communication protocols, along with testing and certification of low- and high-voltage equipment as per national and international standards. He served as Chief Executive Officer of one of India's largest Power Engineering Research Institutes from March 2010 to March 2015, during which he upgraded its seven laboratories to meet global IEC and BIS standards. Since 2015, he has been working as an Independent Consultant, advising utilities on new technologies, equipment specifications, market studies, and capacity building in areas such as SCADA, AMI, storage systems, safety, and quality assurance of electrical equipment.
              </FONT></P>
            </TD>
          </TR>
          
          <!-- BP Singh - Existing jury member (not in 2026 document - kept as-is) -->
          <!-- <TR>
            <TD WIDTH=30% VALIGN=TOP STYLE="border-top: none; border-bottom: 1.50pt solid #ed7d31; border-left: 1.50pt solid #ed7d31; border-right: none; padding-top: 0in; padding-bottom: 0.1in; padding-left: 0.1in; padding-right: 0in">
              <P ALIGN=JUSTIFY STYLE="margin-bottom: 0.11in"><IMG SRC="images/2025/BP.jpg" NAME="Picture 2" ALIGN=BOTTOM WIDTH=190 HEIGHT=220 BORDER=0></P>
              <P><FONT ><B>Mr. BP Singh&nbsp;&nbsp;&nbsp;<BR>Former Member<BR>Delhi Electricity Regulatory Commission (DERC)</B></FONT></P>
            </TD>
            <TD WIDTH=70% STYLE="border-top: none; border-bottom: 1.50pt solid #ed7d31; border-left: 1.50pt solid #ed7d31; border-right: 1px solid #ed7d31; padding-top: 0in; padding-bottom: 0.1in; padding-left: 0.1in; padding-right: 0.1in">
              <P ALIGN=JUSTIFY STYLE="margin-bottom: 0.11in"><FONT > 
                Mr. BP Singh   
                Former Member
                Delhi Electricity Regulatory Commission (DERC) Mr. BP Singh is a graduate in Mining Engineering from Indian School of Mines, Dhanbad and has over 40 years of experience in the power & energy sector.  
                He was a Former Member in DERC (Delhi Electricity Regulatory Commission). He has issued three successive Tariff Orders for the period 2014 to 2018, being consumer friendly, were highly acclaimed at all levels. As a part of Power sector Reforms, formulated progressive Regulations on Tariff, Net Metering and Demand Side Management and Modified SOP to make it more consumer friendly. Efficacious remedy for redressal of Consumer's Grievance has been enhanced by making the Regulations consumer friendly and initiated action for creation of legal aid cell for the benefit of the Consumer's.
                Prior to taking up the assignment as Member DERC, he rose to the position of Director (Projects) in NTPC, where he additionally had also held assignments viz, Chairman, BRBCL; Chairman NTPC SCCL Global Ventures Pvt. Ltd.; whole time Director of NTPC Hydro Ltd.; BFSNL Ltd. etc.
                He has been part of numerous high-level committees constituted by the Government of India for formulation of Plan proposals and Policies including Energy Policy, pricing of Coal etc.
                He has actively participated in formulation of policies for the Regulatory Commissions under the aegis of Forum of India Regulators. He has been associated with numerous professional institutions, viz
                <br/>
                1. "Institute Senate Member' – Dr BR Ambedkar National Institute of Technology, Jalandhar;<br/>
                2. Member of General Body & Peer Review Committee of National Institute of Rock Mechanics under Ministry of Mines,<br/>
                3 Member of the Board of Construction Industry Development Council, joint council by Indian Construction industry and Planning Commission,<br/>
                He had been adjudged and awarded Best Director Projects Corporate Excellence Award 2012-13 – GEOMINTECH; Awarded at Brisbane Dadari Project – awarded for project excellence in 25th IPMA World Congress at Brisbane in 2011.
              </FONT></P>
            </TD>
          </TR>
          
          
          <TR>
            <TD WIDTH=30% VALIGN=TOP STYLE="border-top: none; border-bottom: 1.50pt solid #ed7d31; border-left: 1.50pt solid #ed7d31; border-right: none; padding-top: 0in; padding-bottom: 0.1in; padding-left: 0.1in; padding-right: 0in">
              <P ALIGN=JUSTIFY STYLE="margin-bottom: 0.11in"><IMG SRC="images/2025/rajesh.png" alt="Rajesh Bansal" ALIGN=BOTTOM WIDTH=190 HEIGHT=220 BORDER=0></P>
              <P><FONT ><B>Mr. Rajesh Bansal
                <BR>Former CEO of BSES Rajdhani Power Ltd
              </B></FONT></P>
            </TD>
            <TD WIDTH=70% STYLE="border-top: none; border-bottom: 1.50pt solid #ed7d31; border-left: 1.50pt solid #ed7d31; border-right: 1px solid #ed7d31; padding-top: 0in; padding-bottom: 0.1in; padding-left: 0.1in; padding-right: 0.1in">
              <P ALIGN=JUSTIFY STYLE="margin-bottom: 0.11in"><FONT > 
                Rajesh Bansal started his career as Scientist in Indian Space Research Organization. Later he was involved in the development of first Single Phase Electronic Meter, in India. He has worked for various energy meter companies including DZG Germany. In 2004, he joined BSES Delhi, Reliance group, as Head of Meter Management and Energy Audit and in 2021 reached to position of CEO.
                </p>    
                <p>He has good exposure of world-wide metering, data usage and power distribution technology. He has shared his experience with various international meter manufacturers, Meter ASIC designers, Utilities and service providers to Utilities across the globe. He has written a series of papers about "Role of energy meters and usage of meter data", Smart Apps – next step to data analytics, How to leverage benefits from smart grid data, validation of smart metering system, addressing utility objectives.
                </p>        
                <p>Presently he is advising various companies and start Ups, sharing his knowledge and experience at various platform, conduct session on "Fascinating world of power distribution" regularly to enhance interest of student and young professional into core engineering. He is member of various government committees/ task force and Chairman of CBIP Metering manual committee.
                </p>
              </FONT></P>
            </TD>
          </TR> -->
        </TABLE>
      </div>
    </div>
  </div>
</div>

<p align="center" style="line-height: 108%; margin-bottom: 0.11in"></p>
<div class="accordion accordion-flush" id="accordionFlushExample">
  <div class="accordion-item">
    <h2 class="accordion-header" id="flush-headingOne">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseeight" aria-expanded="false" aria-controls="flush-collapseeight">
        <h4 style="color: green;"><strong>TESS 2027 Technical Papers – Selected Abstracts for Full Paper Submission</strong></h4>
      </button>
    </h2>
    <div id="flush-collapseeight" class="accordion-collapse collapse" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body">
        @php
          $selectedTechnicalPapers = [
            ["1", "2027001", "Enabling Policies, Regulations and Skilled Workforce", "Negative Floor Price in Indian Electricity Market: Rationale, Economics and Implications", "S K Soonee", "POSOCO"],
            ["2", "2027002", "Enabling Policies, Regulations and Skilled Workforce", "ESG Enabled Gender Balanced Workforce at BSES", "Munish Sharma", "BSES Rajdhani Power Ltd."],
            ["3", "2027003", "Enabling Policies, Regulations and Skilled Workforce", "From Renewable Purchase to Renewable Consumption Obligations in Maharashtra: A Regulatory Perspective", "Raviraj Vilas Kadam", "Maharashtra State Electricity Distribution Co. Ltd."],
            ["4", "2027004", "Smart Microgrids and Resilient Power Systems", "Hybrid Deep Learning and Anomaly Detection for Proactive Solar Inverter Health Monitoring Using Live Plant SCADA Data", "Koduru Sriranga Suprabhath", "L&T Construction"],
            ["5", "2027005", "Smart Microgrids and Resilient Power Systems", "Islands of Certainty: AI-Enabled Smart Microgrids for Resilient Critical Infrastructure in the Age of AI", "Gaurav Kapoor", "TekUncorked AIIoT Pvt Ltd"],
            ["6", "2027006", "Smart Microgrids and Resilient Power Systems", "Enhancing Distribution Grid Resilience Through Neutral Current Transformer Based Detection of High Impedance Faults in 11 kV Networks", "Jagannath Singh", "Tp Northern Odisha Distribution Limited"],
            ["7", "2027007", "Smart Microgrids and Resilient Power Systems", "AI-Enabled Smart Microgrids for Resilient Critical Infrastructure: A Framework for Adaptive Power System Operation", "Mohammedvaris Sannu Khan", "Government Polytechnic Diu"],
            ["8", "2027008", "Smart Microgrids and Resilient Power Systems", "AI-Driven Self-Healing Distribution Network Through RMU Auto Transfer of Source", "Sukhendu Dash", "TP Western Odisha Distibution Limited"],
            ["9", "2027009", "Demand-Side Flexibility", "Smart Meters, TOU Tariffs, V2G and AI-Managed Smart Campuses", "Pinaki Sur", "TP Northern Odisha Distributon Limited"],
            ["10", "2027010", "Demand-Side Flexibility", "Transforming Prosumers into Grid Assets through Behind-the-Meter Storage and Virtual Power Plants for Flexible Distribution Networks in India", "Sachin Rathod", "Gujarat Power Research & Development Cell, GUVNL"],
            ["11", "2027011", "Demand-Side Flexibility", "Meter 360: Intelligent Consumer Metering Insights for Smarter Utility Operations", "Saksham Gangwar", "Noida Power Company Limited"],
            ["12", "2027012", "Demand-Side Flexibility", "Smart Meter Installation, Commissioning and the Future: Utility Experience", "R G Nagariya", "Madhya Gujarat Vij Company Limited (MGVCL)"],
            ["13", "2027013", "Demand-Side Flexibility", "AI-Managed Smart Campuses for Demand-Side Flexibility", "Namrata Singh", "TRC Companies (WSP Global)"],
            ["14", "2027014", "Demand-Side Flexibility", "Preventing the Second Peak: An AI-Assisted Business Process Framework for Managing Post-Event Rebound in Smart Buildings and Electric-Vehicle Charging", "Subheli Subhechha", "Accenture"],
            ["15", "2027015", "Demand-Side Flexibility", "Smart Meters, Time-of-Use (TOU) Tariffs, Vehicle-to-Grid (V2G) and AI-Managed Smart Buildings and Campuses", "Rupanjana Debnath", "Siemens"],
            ["16", "2027016", "Demand-Side Flexibility", "Beyond Billing: Leveraging Advanced Metering Infrastructure as a Demand Response Tool", "Garima Agarwal", "Landis+Gyr Limited"],
            ["17", "2027017", "Demand-Side Flexibility", "The Meter Is Not the Bottleneck: Metering Data, AI and Demand-Side Flexibility in Latin American Electricity Distribution", "Joaquín Lazo Sánchez", "San Sebastian University"],
            ["18", "2027018", "Demand-Side Flexibility", "AI-Managed EV Charging as a Demand-Side Flexibility Resource: Peak-Aware Smart Charging under Time-of-Day Tariffs", "Jitendra Singh", "Swami Keshvanand Institute of Technology, Management & Gramothan, Jaipur"],
            ["19", "2027019", "Demand-Side Flexibility", "Artificial Intelligence-Enabled Electric Vehicle Charging and Demand-Side Management for Renewable-Integrated Smart Grids", "Golla Naresh Kumar", "B V Raju Institute of Technology Narsapur"],
            ["20", "2027020", "Demand-Side Flexibility", "Smart Meter- Enabled Demand-Side Flexibility", "Srimanta Kumar Parida", "Tata Power Western Odisha Distribution Limited (TPWODL)"],
            ["21", "2027021", "Demand-Side Flexibility", "Incremental Sales due to Market Competitive Tariff Way for Discom Sustenance", "Billuri Narayana Prasanna", "TP Western Odisha Distribution Limited (TPWODL)"],
            ["22", "2027022", "Demand-Side Flexibility", "EV based Demand-Side Flexibility Framework for Smart Campuses with V2G Integration", "Nikita Teggi", "Bosch"],
            ["23", "2027023", "Demand-Side Flexibility", "AI-Driven Demand Side Management in the Indian Power Sector: Orchestrating DERs, EV Flexibility, and Market Integration", "Radhika Garg", "Bosch"],
            ["24", "2027024", "Demand-Side Flexibility", "Capability Assessment Framework and Digital Readiness Score for Smart Metering Systems: Enabling Demand-Side Flexibility and a Resilient Digital Grid", "Shailendra Goyal", ""],
            ["25", "2027025", "Demand-Side Flexibility", "Beckn-based Open Network Digital Platform for Scalable, Aggregator-Led Demand Flexibility with BYPL", "Sunil Sharma", "Tata Power Western Odisha Distribution Limited (TPWODL)"],
            ["26", "2027026", "New Architecture and Control Systems for the Green Grid", "Genetic-Algorithm Coordination of Smart Photovoltaic Inverter Operating Modes for Hosting-Capacity Enhancement in Radial Distribution Feeders", "Kishor Shinde", "Maharashtra State Electricity Distribution Co (MSEDCL)"],
            ["27", "2027027", "New Architecture and Control Systems for the Green Grid", "Advancing Green Grid Control Systems through IEC 61850 Process Bus: Practical Commissioning Challenges and Solutions", "Akshay Sharma", "Power Grid Corporation of India Limited"],
            ["28", "2027028", "New Architecture and Control Systems for the Green Grid", "Sustainability as a Control Layer: A Generative and Agentic AI Framework for Grid Lifecycle Sustainability, from Planning to Decommissioning", "Bharat Gupta", "Accenture Technologies"],
            ["29", "2027029", "Advanced Transmission Infrastructure", "Transmission Topology Optimization Potentials of Network Re-configurations in India", "S K Soonee", "POSOCO"],
            ["30", "2027030", "Advanced Transmission Infrastructure", "Reliability & Resilience Imperatives of Communication Infrastructure for Advanced Metering Infrastructure", "Vijaya Kamath", "Sensorise Smart Solutions Private Limited"],
            ["31", "2027031", "Advanced Transmission Infrastructure", "Emerging Transmission Infrastructure in India", "Anish Garg", "Delhi Transco Ltd"],
            ["32", "2027032", "AI and Digital Superintelligence for Grid Management", "Ambition Ahead of Foundations: Benchmarking AI and Data Readiness in Latin American Electricity Distribution", "Joaquín Lazo Sánchez", "San Sebastian University"],
            ["33", "2027033", "AI and Digital Superintelligence for Grid Management", "Agentic AI-Orchestrated Digital Twins for Real-Time Autonomous Grid Control and Predictive Resilience in High-AI-Load Power Systems", "Aniket Kumar", "British Petroleum"],
            ["34", "2027034", "AI and Digital Superintelligence for Grid Management", "A Multi-Objective Hosting-Capacity Enhancement Framework for Low-Voltage Distribution Networks Using Tri-Modal Smart Inverters with Genetic-Algorithm-Coordinated Dispatch", "Kishor Shinde", "Maharashtra State Electricity Distribution Co (MSEDCL)"],
            ["35", "2027035", "AI and Digital Superintelligence for Grid Management", "Coordinated Smart-Inverter Reactive Dispatch for Power-Quality Compliance and Transformer-Life Extension on Solar-Rich Low-Voltage Feeders", "Kishor Shinde", "Maharashtra State Electricity Distribution Co (MSEDCL)"],
            ["36", "2027036", "AI and Digital Superintelligence for Grid Management", "AI-Driven Smart Meter Communication Reliability: Predictive Analytics and Network Optimization for AMI", "Mohit Agarwal", "Tata Power Delhi Distribution Ltd."],
            ["37", "2027037", "AI and Digital Superintelligence for Grid Management", "Asset Investment Optimization for Enhancing Monsoon Resilience of Urban Distribution Networks", "Hemant Menaria", "Accenture"],
            ["38", "2027038", "AI and Digital Superintelligence for Grid Management", "Scalable Short-Term Electricity Load Forecasting Using Large-Scale Smart Meter Data: A Comparative Big-Data and Deep Learning Framework", "Yashmeet Baid", "RV University"],
            ["39", "2027039", "AI and Digital Superintelligence for Grid Management", "Integrated Drone Intelligence for Digitizing and Inspecting Electrical Distribution Assets", "Dipankar Biswas", "TP Southern Odisha Distribution Limited (TPSODL)"],
            ["40", "2027040", "AI and Digital Superintelligence for Grid Management", "A Hybrid Local-First AMI 2.0 Architecture for Agentic AI in Utility Operations", "Goutham Mohan", "TRC Companies Pvt Ltd"],
            ["41", "2027041", "AI and Digital Superintelligence for Grid Management", "AI-Driven Parameter Extraction from Tender Documents for Automated SLD Workflow in Substation Engineering", "Mulagapaka Lahari", "L&T Construction"],
            ["42", "2027042", "AI and Digital Superintelligence for Grid Management", "Smart SLD Automation: AI-Assisted Digitalization, Creation and Editing for Power System Engineering Workflows", "Kartick Chandra Show", "L&T Construction"],
            ["43", "2027043", "AI and Digital Superintelligence for Grid Management", "Resilience for Driving Reliability: An AI-Enabled Decision Intelligence Framework for Distribution Grid O&M and Planning", "Adarsh Nagarajan", "BSES Rajdhani Power Limited"],
            ["44", "2027044", "AI and Digital Superintelligence for Grid Management", "Consumer Connect 2.0: Building a Consumer-to-Grid Digital Thread for AI-Ready, Flexible and ESG-Intelligent Distribution Networks", "Munish Sharma", "BSES Rajdhani Power Ltd."],
            ["45", "2027045", "AI and Digital Superintelligence for Grid Management", "DTDR- Digital Twin-Driven Reliability: Enhancing Distribution Network Reliability with Digital Twins, Distribution automation - Guided Operations, and Predictive Maintenance", "Rajendra Kumar Sahu", "TP Western Odisha Distribution Limited"],
            ["46", "2027046", "AI and Digital Superintelligence for Grid Management", "Estimation of Low-Voltage Distribution Network Topology and Actionable Phase Redistribution Analytics Using Smart Meter Data", "D. A. Sheth", "Madhya Gujarat Vij Company Limited (MGVCL)"],
            ["47", "2027047", "AI and Digital Superintelligence for Grid Management", "From Smart Meter Data to Actionable Grid Intelligence: AI-Enabled Analytics and Command, Monitoring and Control Centres (CMCC) in Distribution Utilities", "A.H. Parmar", "Madhya Gujarat Vij Company Limited (MGVCL)"],
            ["48", "2027048", "AI and Digital Superintelligence for Grid Management", "In-House AI-Enabled CCTV Analysis System for Critical Infrastructure Protection in Smart Grids and Resilient Power Systems", "Swagat Narayan Mohanty", "TP Western Odisha Distribution Limited(TPWODL)"],
            ["49", "2027049", "AI and Digital Superintelligence for Grid Management", "From Reactive to Autonomous: Operationalizing Digital Twins and Predictive Maintenance in Utility Enterprise Systems", "Ashish Yadav", "NPCL"],
            ["50", "2027050", "AI and Digital Superintelligence for Grid Management", "How Much Control Should We Hand Over? Graded Autonomy Framework for AI-based Grid Management", "Gaurav Kapoor", "TekUncorked AIIoT Pvt Ltd"],
            ["51", "2027051", "AI and Digital Superintelligence for Grid Management", "A Satellite-Driven Framework for Net Grid Demand Forecasting in Solar-Integrated Distribution Networks", "Arindam Das", "BioSky Space Innovations Private Limited"],
            ["52", "2027052", "AI and Digital Superintelligence for Grid Management", "AI Driven Operational Intelligence for Distribution Grids: From Smart Meter Data to Predictive Asset and Anomaly Management", "Ashish Joshi", "BSES Yamuna Power Limited"],
            ["53", "2027053", "AI and Digital Superintelligence for Grid Management", "Closed-Loop Weather-Aware Adaptive Hybrid AI for Short-Term Load Forecasting in Distribution Grid Operations", "Bharat Adhikary", "TP Northern Odisha Distribution Limited"],
            ["54", "2027054", "AI and Digital Superintelligence for Grid Management", "Retrieval-Augmented Generation (RAG) for Thermal Power Plant Predictive Maintenance", "Anirban Das", "Ansyst Technology Pvt. Ltd"],
            ["55", "2027055", "AI and Digital Superintelligence for Grid Management", "Low-Cost IoT-Based Condition Monitoring and Predictive Maintenance Framework for Unmanned /installed Rural 33/11 kV Substations", "RS Selvam", "Stelmec LTD"],
            ["56", "2027056", "AI and Digital Superintelligence for Grid Management", "Towards Intelligent Smart Grids: AI-Assisted Billing Analytics for Predictive Meter Tamper Detection", "Ishika Tiwari", "CESC Rajasthan"],
            ["57", "2027057", "AI and Digital Superintelligence for Grid Management", "Agentic AI on a Distribution Grid Digital Twin: Demand Forecasting, Supervised Autonomous Control and Predictive Maintenance for DISCOMs", "Vivek Paliwal", "Crosslynx Technologies Pvt. Ltd."],
            ["58", "2027058", "AI and Digital Superintelligence for Grid Management", "Rethinking Grid Demand in the Era of Rooftop Solar: A Data-Driven Assessment of Maharashtra", "Shashank Jewalikar", "Maharashtra State Load Despatch Centre (MSLDC)"],
            ["59", "2027059", "AI and Digital Superintelligence for Grid Management", "Short-Term Electricity Demand Forecasting for Maharashtra Power System Using Machine Learning and Rolling Retraining", "Shashank Jewalikar", "Maharashtra State Load Despatch Centre (MSLDC)"],
            ["60", "2027060", "AI and Digital Superintelligence for Grid Management", "DRISHTI: SCED Framework for Enhanced Situational Awareness in Maharashtra, India", "Shashank Jewalikar", "Maharashtra State Load Despatch Centre (MSLDC)"],
            ["61", "2027061", "AI and Digital Superintelligence for Grid Management", "Beyond Thermography: AI-Enabled Asset Health Monitoring", "Om Prakash Rathore", "TP Western Odisha Distribution Limited (TPWODL)"],
            ["62", "2027062", "AI and Digital Superintelligence for Grid Management", "24/7 Carbon-Free Electricity: A Maturity Model and Implementation Framework for Annual Renewable Claims to Hourly Decarbonised Power Systems", "Jagpreet Walia", "Murdoch University, CFE Energy"],
            ["63", "2027063", "AI and Digital Superintelligence for Grid Management", "Digital Twin of Power Transformer", "Adesh Golash", "BSES Rajdhani Power Limited, Delhi"],
            ["64", "2027064", "AI and Digital Superintelligence for Grid Management", "Adaptive Solar Scheduling under Weather Uncertainty in the Indian Power Market", "Harsh Tiwari", "NTPC LIMITED"],
            ["65", "2027065", "Cyber Security, Quantum Safe and Lattice-Based Cryptography", "Cybersecurity in Electricity Distribution: The Missing Link of the Energy Transition in Latin America", "Joaquín Lazo Sánchez", "San Sebastian University"],
            ["66", "2027066", "Cyber Security, Quantum Safe and Lattice-Based Cryptography", "Lattice-Based Proxy Re-Encryption for Post-Quantum Migration of Legacy Distributed Energy Resources", "Navneet Singh", "GNA University"],
            ["67", "2027067", "Cyber Security, Quantum Safe and Lattice-Based Cryptography", "Evaluating a Hybrid Post-Quantum Trust Architecture for OT Systems", "Joshua Danny Koyeerath", "Hitachi Energy"],
            ["68", "2027068", "Cyber Security, Quantum Safe and Lattice-Based Cryptography", "Post-Quantum Secure Authentication for Smart Grids Using Lattice-Based Cryptography", "Chetan Kumar", "Galgotias University"],
            ["69", "2027069", "Cyber Security, Quantum Safe and Lattice-Based Cryptography", "Protocol-Aware, Non-Intrusive Anomaly Detection for DNP3-Based Smart Grid SCADA Systems", "Ananya D Shetty", "C-DAC: Centre for Development of Advanced Computing"],
            ["70", "2027070", "Emerging Space Technologies", "Strategic Frontiers for Data Centres: Determining Sustainable Competitive Advantage Across Land, Orbit and Sea", "Jagath Kumar", "Hitachi Energy Technology service PVT Ltd"],
            ["71", "2027071", "Grid-Scale and Long-Duration Energy Storage", "Bankable and Resilient Grid-scale Energy Storage for India - A Techno-economic Perspective", "Rashesh Vagadia", "Accenture Strategy & Consulting"],
            ["72", "2027072", "Grid-Scale and Long-Duration Energy Storage", "Techno-Economic Assessment of a Solar PV Battery Energy Storage System for Peak Power and Demand Side Management", "Dwipen Boruah", "Global Sustainable Energy Solutions India Pvt. Ltd."],
            ["73", "2027073", "Grid-Scale and Long-Duration Energy Storage", "Deployment of BESS in power sector in India: Use cases and Emerging Scenario", "Devansh", "Amity University, NOIDA"],
            ["74", "2027074", "Offshore and Floating Wind", "Beyond LCOE: Peak-Hour Value and Premium Offtake to Close India's Offshore Wind Viability Gap", "Aditya Dutt Mishra", "Accenture"],
            ["75", "2027075", "Autonomous and Zero Emission Vehicles", "Grid Aware Energy Management for Autonomous and Zero Emission Vehicles", "Aashutosh Soni", "Cognizant Technology Solutions Pvt. Ltd."],
            ["76", "2027076", "Autonomous and Zero Emission Vehicles", "Trip Displacement and Carbon Reduction in Zero Tailpipe Emission Last-Mile Delivery: A Scenario-Based Assessment of Quick Commerce in Indian Cities", "Dwipen Boruah", "Global Sustainable Energy Solutions India"],
            ["77", "2027077", "Next-Generation Solar", "Integrating Perovskites, Bifacial Modules and Agrivoltaics for Next-Generation Solar Energy Systems", "Subhankar Palit", "Standard Chartered Global Business Services"],
            ["78", "2027078", "Next-Generation Solar", "SURGE- Solar Uptake through Replicable Grid-enabled Execution", "Dayanand B Vanmore", "TP Western Odisha Distribution Ltd, Odisha"],
            ["79", "2027079", "Green Hydrogen and Industrial Decarbonisation", "Decarbonisation Pathways for the Indian Steel Industry: Role of Green Hydrogen", "Navpreet Saini", "IRADe"],
            ["80", "2027080", "Green Hydrogen and Industrial Decarbonisation", "Cost effective green hydrogen and scope of application", "Rajan Varshney", "NTPC"],
            ["81", "2027081", "Everything to the Grid Energy Systems for the Reimagined Grid", "For the Reimagined Grid: Everything to the Grid Energy Systems", "Gufran Basit", "Persistent Systems"],
            ["82", "2027082", "Everything to the Grid Energy Systems for the Reimagined Grid", "Measuring Grid Readiness: A Resilience Diagnostic for India Transmission and Distribution System", "Anindita Roy", "Accenture Strategy & Consulting"],
            ["83", "2027083", "Everything to the Grid Energy Systems for the Reimagined Grid", "Planning Delhi as One System: An Integrated Economic and Network Modelling Framework for Wires and Non-Wires Investment Decisions", "Adarsh Nagarajan", "BSES Rajdhani Power Limited"],
            ["84", "2027084", "Everything to the Grid Energy Systems for the Reimagined Grid", "Voltage Profile Assessment and Adaptive Voltage Regulation for Distribution Transformer Centers, due to Impact of High Penetration of Decentralized Solar Photovoltaic Systems : A Case Study of MSEDCL Distribution Network at Nagpur.", "Prasad T. Reshme", "MSEDCL"],
            ["85", "2027085", "Everything to the Grid Energy Systems for the Reimagined Grid", "Space Weather Driven Geomagnetically Induced Currents: A Monitoring and Risk Assessment Framework for Resilient Power Grids in India", "Ajay Kumar", "University of Mumbai/SpaceProbe Pvt Ltd"],
            ["86", "2027086", "Everything to the Grid Energy Systems for the Reimagined Grid", "Integrated Coordinated Optimization Framework for Grid-to-Vehicle (G2V) and Vehicle-to-Grid (V2G) Operation in Smart Grids", "Shivangi", "IGDTUW"],
            ["87", "2027087", "Agentic AI-Based VPP-ESS Interconnections for Grid Flexibility", "\"AI-Orchestrated Virtual Power Plants and Energy Storage Systems: Enabling Autonomous Grid Flexibility of the Future\".", "Kumaravelan & Aashutosh Soni", "Cognizant"],
            ["88", "2027088", "Agentic AI-Based VPP-ESS Interconnections for Grid Flexibility", "Hill Chart-Aware Agentic AI for Hydro BESS Coordination in Solar Wind Virtual Power Plants Providing Secondary Reserve Ancillary Services", "Shubhra Shah", "NHPC Ltd"],
            ["89", "2027089", "Agentic AI-Based VPP-ESS Interconnections for Grid Flexibility", "AI-Enabled VPP-ESS Architecture for Autonomous Multi-Timescale Grid Flexibility: An NHPC Hydro-PSP-Solar-Wind Framework", "Prakash Chand Sharma", "NHPC LTD"],
            ["90", "2027090", "New Loads and New Customers", "The Last Free Megawatt: Unlocking Hidden Grid Capacity Before AI Data Centres Consume It", "Abhinav Yadav", "Ernst & Young India"],
            ["91", "2027091", "New Loads and New Customers", "Design of a Proactive Utility Complaint Management System.", "Akansha Kansal", "Noida Power Company Limited"],
            ["92", "2027092", "New Loads and New Customers", "GW Scale AI Data Centres, MW Scale EV Charging Stations; and Billions of Humanoid Robots and Trillions of AI Agents", "Anand Kumar", "PTC India Limited"],
            ["93", "2027093", "New Loads and New Customers", "Open Access Power Transactions for Large-Scale EV Charging Infrastructure in India's Tier-II and Tier-III Urban Centers: Technical Barriers, Techno-Economic Drivers, and an Integrated Roadmap", "Brijesh Singh", "School of Energy and Sustainability Engineering, Symbiosis Skills and Professional University, Pune"],
            ["94", "2027094", "The Cooling Challenge", "Cooling on Demand: Turning District Cooling into a Flexible Resource for India's Distribution Grid", "Subhojit Sarkar", "Cognizant Technology Solutions Private Limited"],
            ["95", "2027095", "The Cooling Challenge", "Empirical Assessment of CaaS and DCS for Grid Flexibility", "Srikant Kasturi", "Veolia Engineering and Consulting"],
            ["96", "2027096", "The Cooling Challenge", "Cost Effective Greener Cooling", "Rajan Varshney", "NTPC"],
            ["97", "2027097", "Powering Data Centres", "The AI-Ready Grid: Reimagining Power Systems for GW-Scale Data Centres", "Ishita Bansal", "BSES Bhawan"],
            ["98", "2027098", "Powering Data Centres", "Evaluating Land-Based, Subsea and Orbital Data Centres for Sustainable and Resilient Computing Infrastructure", "Subhankar Palit", "Standard Chartered Global Business Services"],
            ["99", "2027099", "Powering Data Centres", "From Grid Burden to Grid Asset: Flexible Headroom and Ride-Through Requirements for India's AI Data Centres", "Aditya Dutt Mishra", "Accenture"],
            ["100", "2027100", "Powering Data Centres", "The Gravity of Compute: How Orbital Data Centers Will Reprice Energy, Land, and Capital", "Vishak Sridharan", "Accenture Strategy & Consulting"],
            ["101", "2027101", "Wired and Wireless Charging of EVs, Drones, Humanoid Robots and Flying Cars", "Drone Enabled Intelligence for Power Distribution Networks: From Asset Mapping to Predictive Maintenance", "Jignesh Borisagar", "Gujarat Power Research and Development"],
            ["102", "2027102", "Digital Energy Grids", "Autonomous Device to Device Energy Trading Architecture for India's Digital Grid", "Dyadip Mukhopadhyay", "Cognizant Technology Solutions Pvt. Ltd."],
            ["103", "2027103", "Everything to the Grid Energy Systems for the Reimagined Grid", "From Urban Resources to Grid Resources: An Intelligent Architecture for the Reimagined Urban Grid", "Hemant Menaria", "Accenture"],
            ["104", "2027104", "Everything to the Grid Energy Systems for the Reimagined Grid", "Reimagining RMU Switching-one design many deployments", "Sukhendu Dash", "TP Western Odisha Distibution Limited"],
            ["105", "2027105", "Agentic AI-Based VPP-ESS Interconnections for Grid Flexibility", "Agentic AI-Based VPP-ESS Interconnections: A Multi-Agent Architecture for Autonomous Grid Flexibility", "Praven Kumar V", "Accenture"],
            ["106", "2027106", "Agentic AI-Based VPP-ESS Interconnections for Grid Flexibility", "Agentic AI-Based VPP-ESS Interconnections", "Himanshu Sinha", "Cognizant Technology Solutions"],
            ["107", "2027107", "Agentic AI-Based VPP-ESS Interconnections for Grid Flexibility", "Autonomous Multi-Agent Intelligence for Virtual Power Plant and Energy Storage System Coordination in Smart Grids", "Suman Sharma", "SKIT M&G Jaipur"],
            ["108", "2027108", "Wired and Wireless Charging of EVs, Drones, Humanoid Robots and Flying Cars", "Selecting Wired and Wireless Charging Pathways for Electric Vehicles, Robots, Drones and eVTOL Aircraft", "Subhankar Palit", "Standard Chartered Global Business Services"],
            ["109", "2027109", "Wired and Wireless Charging of EVs, Drones, Humanoid Robots and Flying Cars", "When Communication Is the Safety Function: Laboratory Evidence of Signal-Integrity Regression and Protocol Fragility in AC and DC EV Chargers", "Jeykishan Kumar K", "Central Power Research Institute"],
            ["110", "2027110", "Digital Energy Grids", "AI-Based Digital Energy Grids: Digital Twin Enabled Virtual Power Plants for P2P Green Energy Exchange Between Smart Devices", "T. Kesavan", "Easwari Engineering College"],
            ["111", "2027111", "Digital Energy Grids", "Carbon Aware P2P Electricity Trading on Digital Grids", "Namrata Singh", "TRC Companies (WSP Global)"],
          ];
        @endphp
        <div style="overflow-x: auto;">
          <table width="100%" cellpadding="5" cellspacing="0" border="1" style="border-collapse: collapse; margin-bottom: 30px; min-width: 1100px;">
            <thead>
              <tr>
                <th colspan="6" style="background: #EF7B00; text-align: center;">Top 111 – TESS 2027 Technical Papers – Selected Abstracts for Full Paper Submission</th>
              </tr>
              <tr>
                <th>S. No.</th>
                <th>Paper ID</th>
                <th>Theme</th>
                <th>Title of the Technical Paper</th>
                <th>Lead Author</th>
                <th>Organization</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($selectedTechnicalPapers as $paper)
                <tr>
                  @foreach ($paper as $value)
                    <td style="vertical-align: top;">{{ $value }}</td>
                  @endforeach
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
	  <p align="center" style="line-height: 108%; margin-bottom: 0.11in"></p>
	  <div class="accordion accordion-flush" id="accordionFlushExample">
  <div class="accordion-item">
    <h2 class="accordion-header" id="flush-headingOne">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseD" aria-expanded="false" aria-controls="flush-collapseD">
       <H4 style="color: green;"><strong>View/Download Published Technical Papers</strong></style></H4>
      </button>
    </h2>
    <div id="flush-collapseD" class="accordion-collapse collapse" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body">
	  <table class=MsoNormalTable border=1 cellspacing=0 cellpadding=0 width=926
 style='width:100%;border-collapse:collapse;border:none'>
 <tr style='height:33.0pt'>
  <td width=73 style='width:54.45pt;border:solid windowtext 1.0pt;background:
  #92D050;padding:0in 5.4pt 0in 5.4pt;height:33.0pt'>
  <p class=MsoNormal align=center style='margin-top:0in;margin-right:0in;
  margin-bottom:0in;margin-left:-6.0pt;text-align:center;text-indent:7.1pt;
  line-height:normal'><b><span lang=EN-IN style='color:black'>Year</span></b></p>
  </td>
  <td width=201 style='width:150.85pt;border:solid windowtext 1.0pt;border-left:
  none;background:#92D050;padding:0in 5.4pt 0in 5.4pt;height:33.0pt'>
  <p class=MsoNormal align=center style='margin-top:0in;margin-right:0in;
  margin-bottom:0in;margin-left:-6.0pt;text-align:center;text-indent:7.1pt;
  line-height:normal'><b><span lang=EN-IN style='color:black'>Title</span></b></p>
  </td>
  <td width=265 style='width:198.45pt;border:solid windowtext 1.0pt;border-left:
  none;background:#92D050;padding:0in 5.4pt 0in 5.4pt;height:33.0pt'>
  <p class=MsoNormal align=center style='margin-top:0in;margin-right:0in;
  margin-bottom:0in;margin-left:-6.0pt;text-align:center;text-indent:7.1pt;
  line-height:normal'><b><span lang=EN-IN style='color:black'>Shortlisted Papers
for Presentation
and Publication</span></b></p>
  </td>
  <td width=180 style='width:134.65pt;border:solid windowtext 1.0pt;border-left:
  none;background:#92D050;padding:0in 5.4pt 0in 5.4pt;height:33.0pt'>
  <p class=MsoNormal align=center style='margin-top:0in;margin-right:0in;
  margin-bottom:0in;margin-left:-6.0pt;text-align:center;text-indent:7.1pt;
  line-height:normal'><b><span lang=EN-IN style='color:black'>Published
Compendium</span></b></p>
  </td>
  <td width=208 style='width:155.95pt;border:solid windowtext 1.0pt;border-left:
  none;background:#92D050;padding:0in 5.4pt 0in 5.4pt;height:33.0pt'>
  <p class=MsoNormal align=center style='margin-top:0in;margin-right:0in;
  margin-bottom:0in;margin-left:-6.0pt;text-align:center;text-indent:7.1pt;
  line-height:normal'><b><span lang=EN-IN style='color:black'>Published Technical
Papers</span></b></p>
  </td>
 </tr>

 <tr style='height:30.0pt'>
  <td width=73 style='width:54.45pt;border:solid windowtext 1.0pt;border-top:
  none;padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal align=center style='margin-bottom:0in;text-align:center;
  line-height:normal'><span lang=EN-IN style='color:black'>2026</span></p>
  </td>
  <td width=201 style='width:150.85pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'>TECHNICAL PAPERS – ISUW 2026</span></p>
  </td>
  <td width=265 style='width:198.45pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'><a href="#" target="_blank">2026 Shortlisted Papers for Presentation and Publication</a></p>
  </td>
  <td width=180 style='width:134.65pt;border-top:none;border-left:none
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'>Compendium of Technical Papers India Smart Utility Week 2026</span></p>
  </td>
  <td width=208 nowrap style='width:155.95pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal align=center style='margin-bottom:0in;text-align:center;
  line-height:normal'><span lang=EN-IN style='color:black'>2026 Published Technical Paper</span></p>
  </td>
 </tr>

 <tr style='height:30.0pt'>
  <td width=73 style='width:54.45pt;border:solid windowtext 1.0pt;border-top:
  none;padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal align=center style='margin-bottom:0in;text-align:center;
  line-height:normal'><span lang=EN-IN style='color:black'>2025</span></p>
  </td>
  <td width=201 style='width:150.85pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'>TECHNICAL PAPERS – ISUW 2025</span></p>
  </td>
  <td width=265 style='width:198.45pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'><a href="#" target="_blank">2025 Shortlisted Papers for Presentation and Publication</a></span></p>
  </td>
  <td width=180 style='width:134.65pt;border-top:none;border-left:none
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'>Compendium of Technical Papers India Smart Utility Week 2025</span></p>
  </td>
  <td width=208 nowrap style='width:155.95pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal align=center style='margin-bottom:0in;text-align:center;
  line-height:normal'><span lang=EN-IN style='color:black'>2025 Published Technical Paper</span></p>
  </td>
 </tr>

 <tr style='height:30.0pt'>
  <td width=73 style='width:54.45pt;border:solid windowtext 1.0pt;border-top:
  none;padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal align=center style='margin-bottom:0in;text-align:center;
  line-height:normal'><span lang=EN-IN style='color:black'>2024</span></p>
  </td>
  <td width=201 style='width:150.85pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'>TECHNICAL PAPERS – ISUW 2024</span></p>
  </td>
  <td width=265 style='width:198.45pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'><a href="images/2026/ISUW2024TechnicalPaper.pdf" target="_blank">2024 Shortlisted Papers for Presentation and Publication</a></span></p>
  </td>
  <td width=180 style='width:134.65pt;border-top:none;border-left:none
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'><a href="https://indiasmartgrid.org/white-papers-technical-reports" target="_blank">Compendium of Technical Papers India Smart Utility Week 2024</a></span></p>
  </td>
  <td width=208 nowrap style='width:155.95pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <a href="https://indiasmartgrid.org/white-papers-technical-reports" target="_blank">2024 Published Technical Paper</a></span></p>
  </td>
 </tr>

 <tr style='height:30.0pt'>
  <td width=73 style='width:54.45pt;border:solid windowtext 1.0pt;border-top:
  none;padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal align=center style='margin-bottom:0in;text-align:center;
  line-height:normal'><span lang=EN-IN style='color:black'>2023</span></p>
  </td>
  <td width=201 style='width:150.85pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'>TECHNICAL PAPERS – ISUW 2023</span></p>
  </td>
  <td width=265 style='width:198.45pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'><a href="https://isuw.in/public/uploads/images/ISUW 2023 Technical Paper List Results_FINAL.pdf" target="_blank">2023 Shortlisted Papers for Presentation and Publication </a></span></p>
  </td>
  <td width=180 style='width:134.65pt;border-top:none;border-left:none
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'><a href="https://www.indiasmartgrid.org/white-papers-technical-reports" target="_blank">Compendium of Technical Papers India Smart Utility Week 2023</a></span></p>
  </td>
  <td width=208 nowrap style='width:155.95pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal align=center style='margin-bottom:0in;text-align:center;
  line-height:normal'><span lang=EN-IN style='color:black'><a href="https://isuw.in/public/uploads/images/ISUW 2023 Technical Paper List Results_FINAL.pdf" target="_blank">2023 Published Technical Paper</a></span></p>
  </td>
 </tr>
 <tr style='height:30.0pt'>
  <td width=73 style='width:54.45pt;border:solid windowtext 1.0pt;border-top:
  none;padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal align=center style='margin-bottom:0in;text-align:center;
  line-height:normal'><span lang=EN-IN style='color:black'>2022</span></p>
  </td>
  <td width=201 style='width:150.85pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'>TECHNICAL PAPERS – ISUW 2022</span></p>
  </td>
  <td width=265 style='width:198.45pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'><a href="https://isuw.in/public/uploads/images/ISUW 2022 Shortlisted Papers for Presentation and Publication.pdf" target="_blank">2022 Shortlisted Papers for Presentation and Publication </a></span></p>
  </td>
  <td width=180 style='width:134.65pt;border-top:none;border-left:none
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'><a href="https://isuw.in/public/uploads/images/ISUW 2022 Technical Paper Compendium_Final (1).pdf" target="_blank">Compendium of Technical Papers India Smart Utility Week 2022</a></span></p>
  </td>
  <td width=208 nowrap style='width:155.95pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal align=center style='margin-bottom:0in;text-align:center;
  line-height:normal'><span lang=EN-IN style='color:black'><a href="https://isuw.in/public/uploads/images/ISUW 2022 Shortlisted Papers for Presentation and Publication (1).pdf" target="_blank">2022 Published Technical Paper</a></span></p>
  </td>
 </tr>
 <tr style='height:30.0pt'>
  <td width=73 style='width:54.45pt;border:solid windowtext 1.0pt;border-top:
  none;padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal align=center style='margin-bottom:0in;text-align:center;
  line-height:normal'><span lang=EN-IN style='color:black'>2021</span></p>
  </td>
  <td width=201 style='width:150.85pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'>TECHNICAL PAPERS – ISUW 2021</span></p>
  </td>
  <td width=265 style='width:198.45pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'><a href="https://isuw.in/public/uploads/images/2021 Shortlisted Papers for Presentation and Publication.pdf" target="_blank">2021 Shortlisted Papers for Presentation and Publication </a></span></p>
  </td>
  <td width=180 style='width:134.65pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'>ISUW 2021 Technical Papers Proceedings of the 7th International Conference and Exhibition on Smart Energy and Smart Mobility for Smart Cities - <a href="https://link.springer.com/book/10.1007/978-981-16-8727-3" target="_blank">https://link.springer.com/book/10.1007/978-981-16-8727-3</a></span></p>
  </td>
  <td width=208 nowrap style='width:155.95pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal align=center style='margin-bottom:0in;text-align:center;
  line-height:normal'><span lang=EN-IN style='color:black'><a href="https://isuw.in/public/uploads/images/2021 Selected Technical Papers for Presentation and Springer Publication.pdf" target="_blank">2021 Published Technical Paper</a></span></p>
  </td>
 </tr>
 <tr style='height:30.0pt'>
  <td width=73 style='width:54.45pt;border:solid windowtext 1.0pt;border-top:
  none;padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal align=center style='margin-bottom:0in;text-align:center;
  line-height:normal'><span lang=EN-IN style='color:black'>2020</span></p>
  </td>
  <td width=201 style='width:150.85pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'>TECHNICAL PAPERS – ISUW 2020</span></p>
  </td>
  <td width=265 style='width:198.45pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'><a href="https://isuw.in/public/uploads/images/2020 Shortlisted Papers for Presentation and Publication.pdf" target="_blank">2020 Shortlisted Papers for Presentation and Publication</a></span></p>
  </td>
  <td width=180 style='width:134.65pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'>ISUW 2020 Proceedings of the 6th International Conference and Exhibition on Smart Grids and Smart Cities -  <a href="https://link.springer.com/book/10.1007/978-981-16-9008-2" target="_blank">https://link.springer.com/book/10.1007/978-981-16-9008-2</a></span></p>
  </td>
  <td width=208 nowrap style='width:155.95pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal align=center style='margin-bottom:0in;text-align:center;
  line-height:normal'><span lang=EN-IN style='color:black'><a href="https://isuw.in/public/uploads/images/2020 Selected Technical Papers for Presentation and Springer Publication.pdf" target="_blank">2020 Published Technical Paper</a></span></p>
  </td>
 </tr>
 <tr style='height:30.0pt'>
  <td width=73 style='width:54.45pt;border:solid windowtext 1.0pt;border-top:
  none;padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal align=center style='margin-bottom:0in;text-align:center;
  line-height:normal'><span lang=EN-IN style='color:black'>2019</span></p>
  </td>
  <td width=201 style='width:150.85pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'>TECHNICAL PAPERS – ISUW 2019</span></p>
  </td>
  <td width=265 style='width:198.45pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'><a href="https://isuw.in/public/uploads/images/2019 Shortlisted Papers for Presentation and Publication.pdf" target="_blank">2019 Shortlisted Papers for Presentation and Publication</a></span></p>
  </td>
  <td width=180 style='width:134.65pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'>ISUW 2019
Proceedings of the
5th International
Conference and
Exhibition on Smart
Grids and Smart
Cities by Springer
Journal - <a href="https://link.springer.c
om/book/10.1007/97
8-981-16-1299-2" target="_blank">
https://link.springer.c
om/book/10.1007/97
8-981-16-1299-2</a></span></p>
  </td>
  <td width=208 nowrap style='width:155.95pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal align=center style='margin-bottom:0in;text-align:center;
  line-height:normal'><span lang=EN-IN style='color:black'><a href="https://isuw.in/public/uploads/images/2019 Published Technical Paper.pdf" target="_blank">2019 Published
Technical Paper </a></span></p>
  </td>
 </tr>
 <tr style='height:30.0pt'>
  <td width=73 style='width:54.45pt;border:solid windowtext 1.0pt;border-top:
  none;padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal align=center style='margin-bottom:0in;text-align:center;
  line-height:normal'><span lang=EN-IN style='color:black'>2018</span></p>
  </td>
  <td width=201 style='width:150.85pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'>TECHNICAL PAPERS – ISUW 2018</span></p>
  </td>
  <td width=265 style='width:198.45pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'><a href="https://isuw.in/public/uploads/images/2018 Shortlisted Papers for Presentation and Publication.pdf" target="_blank">2018 Shortlisted Papers for Presentation and Publication</a></span></p>
  </td>
  <td width=180 style='width:134.65pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'>isuw 2018
Compendium of
Technical Papers by
Springer Journal - <a href="https://link.springer.c
om/book/10.1007%2
F978-981-32-9119-5" target="_blank">
https://link.springer.c
om/book/10.1007%2
F978-981-32-9119-5</a></span></p>
  </td>
  <td width=208 nowrap style='width:155.95pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal align=center style='margin-bottom:0in;text-align:center;
  line-height:normal'><span lang=EN-IN style='color:black'><a href="https://isuw.in/public/uploads/images/2018 Published Technical Paper.pdf" target="_blank">2018 Published
Technical Paper</a></span></p>
  </td>
 </tr>
 <tr style='height:30.0pt'>
  <td width=73 style='width:54.45pt;border:solid windowtext 1.0pt;border-top:
  none;padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal align=center style='margin-bottom:0in;text-align:center;
  line-height:normal'><span lang=EN-IN style='color:black'>2017</span></p>
  </td>
  <td width=201 style='width:150.85pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'>TECHNICAL PAPERS – ISUW 2017</span></p>
  </td>
  <td width=265 style='width:198.45pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'><a href="https://isuw.in/public/uploads/images/2017 Shortlisted Papers for Presentation and Publication.pdf" target="_blank">2017 Shortlisted Papers for Presentation and Publication</a></span></p>
  </td>
  <td width=180 style='width:134.65pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'>isuw 2017:
Compendium of
Technical Papers BY
SPRINGER JOURNAL - <a href="https://link.springer.c
om/book/10.1007/97
8-981-10-8249-8" target="_blank">
https://link.springer.c
om/book/10.1007/97
8-981-10-8249-8</a></span></p>
  </td>
  <td width=208 nowrap style='width:155.95pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal align=center style='margin-bottom:0in;text-align:center;
  line-height:normal'><span lang=EN-IN style='color:black'><a href="https://isuw.in/public/uploads/images/2017 Published Technical Paper.pdf" target="_blank">2017 Published
Technical Paper</a></span></p>
  </td>
 </tr>
  <tr style='height:30.0pt'>
  <td width=73 style='width:54.45pt;border:solid windowtext 1.0pt;border-top:
  none;padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal align=center style='margin-bottom:0in;text-align:center;
  line-height:normal'><span lang=EN-IN style='color:black'>2016</span></p>
  </td>
  <td width=201 style='width:150.85pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'>TECHNICAL PAPERS – ISUW 2016</span></p>
  </td>
  <td width=265 style='width:198.45pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'><a href="https://isuw.in/public/uploads/images/2016 Shortlisted Papers for Presentation and Publication.pdf" target="_blank">2016 Shortlisted Papers for Presentation and Publication</a></span></p>
  </td>
  <td width=180 style='width:134.65pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal style='margin-bottom:0in;line-height:normal'><span
  lang=EN-IN style='color:black'><a href="https://isuw.in/public/uploads/images/Compendium of Technical Papers of isuw 2016 (2).pdf" target="_blank">Compendium of
Technical Papers
India Smart Utility
Week 2016</a></span></p>
  </td>
  <td width=208 nowrap style='width:155.95pt;border-top:none;border-left:none;
  border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
  padding:0in 5.4pt 0in 5.4pt;height:30.0pt'>
  <p class=MsoNormal align=center style='margin-bottom:0in;text-align:center;
  line-height:normal'><span lang=EN-IN style='color:black'><a href="https://isuw.in/public/uploads/images/2016 Published Technical Paper.pdf" target="_blank">2016 Published
Technical Paper</a></span></p>
  </td>
 </tr>
 </table>
	  </div></div></div></div>
	  
	  <p align="center" style="line-height: 108%; margin-bottom: 0.11in"></p>
	  <div class="accordion accordion-flush" id="accordionFlushExample">
  <div class="accordion-item">
    <h2 class="accordion-header" id="flush-headingOne">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseten" aria-expanded="false" aria-controls="flush-collapseten">
       <H4 style="color: green;"><strong>ISUW Technical Paper Secretariat </strong></style></H4>
      </button>
    </h2>
    <div id="flush-collapseten" class="accordion-collapse collapse" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body">
	  <p>For queries, please write to us at <a href="mailto:tp@isuw.in">tp@isuw.in</a></p>
	  </div></div></div></div>
</div>
</div>

 


 
@endsection
