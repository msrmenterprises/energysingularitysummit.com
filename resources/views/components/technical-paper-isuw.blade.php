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

            <h4 style="color:green; text-align:center;">Themes of Technical Papers:</h4>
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
        <p style="text-align: center; margin: 0;">
          <a href="/images/2027/Selected%20111%20Abstracts%20for%20TESS%202027.pdf" target="_blank" rel="noopener">
            Download Selected Abstracts (PDF)
          </a>
        </p>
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