<?php

// File: database/seeders/DepartmentsAndPositionsSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentsAndPositionsSeeder extends Seeder
{
    public function run(): void
    {
        // ─────────────────────────────────────────────────────────────────────
        // DEPARTMENTS
        // ─────────────────────────────────────────────────────────────────────
        $departments = [
            ['code' => 'HR',   'name' => 'Human Resources',          'description' => 'Manages employee relations, recruitment, and organizational development.', 'status' => 'active'],
            ['code' => 'IT',   'name' => 'Information Technology',   'description' => 'Oversees technology systems, software development, and IT infrastructure.', 'status' => 'active'],
            ['code' => 'FIN',  'name' => 'Finance & Accounting',     'description' => 'Manages financial planning, budgeting, reporting, and compliance.', 'status' => 'active'],
            ['code' => 'OPS',  'name' => 'Operations',               'description' => 'Handles day-to-day operational processes and service delivery.', 'status' => 'active'],
            ['code' => 'MKT',  'name' => 'Marketing & Communications','description' => 'Manages branding, campaigns, digital presence, and public relations.', 'status' => 'active'],
            ['code' => 'SALES','name' => 'Sales',                    'description' => 'Drives revenue through client acquisition and account management.', 'status' => 'active'],
            ['code' => 'CSVC', 'name' => 'Customer Service',         'description' => 'Provides support and resolution for client inquiries and concerns.', 'status' => 'active'],
            ['code' => 'LEGAL','name' => 'Legal & Compliance',       'description' => 'Ensures adherence to laws, regulations, and corporate governance.', 'status' => 'active'],
            ['code' => 'ADMIN','name' => 'Administration',           'description' => 'Supports office management, logistics, and administrative operations.', 'status' => 'active'],
            ['code' => 'EXEC', 'name' => 'Executive Office',         'description' => 'Office of the CEO and senior leadership team.', 'status' => 'active'],
        ];

        foreach ($departments as $dept) {
            DB::table('departments')->updateOrInsert(
                ['code' => $dept['code']],
                array_merge($dept, ['created_at' => now(), 'updated_at' => now()])
            );
        }

        $deptIds = DB::table('departments')->pluck('id', 'code');

        // ─────────────────────────────────────────────────────────────────────
        // POSITIONS — each has a base description & requirements template
        // ─────────────────────────────────────────────────────────────────────
        $positions = [

            // ── Human Resources ──────────────────────────────────────────────
            [
                'dept' => 'HR', 'title' => 'HR Assistant', 'level' => 'entry',
                'description' => "Provide administrative support to the HR department in day-to-day operations.\n- Assist in recruitment activities such as posting jobs and scheduling interviews\n- Maintain and update employee records and HR databases\n- Process HR documents including contracts, certificates of employment, and clearances\n- Support onboarding and offboarding procedures\n- Handle employee inquiries regarding HR policies and benefits",
                'requirements' => "- Bachelor's degree in Human Resource Management, Psychology, or related field\n- Fresh graduates are welcome to apply\n- Basic knowledge of HR processes and labor laws\n- Proficient in MS Office (Word, Excel, Outlook)\n- Strong organizational and communication skills\n- Keen attention to detail",
            ],
            [
                'dept' => 'HR', 'title' => 'HR Officer', 'level' => 'mid',
                'description' => "Implement HR programs, policies, and procedures across the organization.\n- Manage end-to-end recruitment and selection process\n- Administer employee benefits, leave management, and timekeeping\n- Conduct onboarding orientation for new hires\n- Handle employee relations concerns and assist in disciplinary proceedings\n- Prepare HR reports and metrics for management review\n- Ensure compliance with labor laws and company policies",
                'requirements' => "- Bachelor's degree in Human Resource Management, Psychology, or related field\n- At least 2–3 years of experience in an HR generalist role\n- Sound knowledge of Philippine Labor Code and DOLE regulations\n- Experience with HRIS or payroll systems is an advantage\n- Excellent interpersonal and conflict resolution skills\n- Strong written and verbal communication skills",
            ],
            [
                'dept' => 'HR', 'title' => 'HR Manager', 'level' => 'managerial',
                'description' => "Lead and oversee all HR functions including recruitment, employee engagement, compensation, and compliance.\n- Develop and implement HR strategies aligned with the company's business objectives\n- Oversee performance management and career development programs\n- Manage total compensation and benefits administration\n- Lead organizational development and culture-building initiatives\n- Ensure compliance with labor laws, SSS, PhilHealth, Pag-IBIG, and BIR requirements\n- Provide guidance to management on HR policies and employee matters",
                'requirements' => "- Bachelor's degree in Human Resource Management, Business Administration, or related field\n- At least 5 years of progressive HR experience with 2 years in a managerial role\n- In-depth knowledge of Philippine labor laws and statutory requirements\n- Experience in organizational development and change management\n- Strong leadership, decision-making, and stakeholder management skills\n- CHRP or equivalent HR certification is an advantage",
            ],
            [
                'dept' => 'HR', 'title' => 'Recruitment Specialist', 'level' => 'mid',
                'description' => "Source, attract, and hire qualified candidates to meet the company's manpower requirements.\n- Design and post job advertisements on various platforms\n- Screen applications and conduct initial interviews\n- Coordinate assessment tests and panel interviews with department heads\n- Manage the applicant tracking system and candidate pipeline\n- Negotiate job offers and coordinate pre-employment requirements\n- Build and maintain a talent pool for current and future hiring needs",
                'requirements' => "- Bachelor's degree in Psychology, Human Resources, or related field\n- 2–3 years of experience in full-cycle recruitment\n- Familiarity with job portals (JobStreet, LinkedIn, Indeed, etc.)\n- Experience in volume hiring or technical recruitment is an advantage\n- Strong sourcing, assessment, and negotiation skills\n- Proficient in applicant tracking systems (ATS)",
            ],
            [
                'dept' => 'HR', 'title' => 'Training & Development Specialist', 'level' => 'mid',
                'description' => "Design, deliver, and evaluate learning and development programs for employees.\n- Conduct training needs analysis (TNA) across departments\n- Develop training materials, modules, and e-learning content\n- Facilitate onboarding, technical, and soft-skills training programs\n- Coordinate with external training providers and accredited institutions\n- Track training attendance, completion rates, and effectiveness\n- Prepare reports on training ROI and capability development outcomes",
                'requirements' => "- Bachelor's degree in Education, Psychology, Human Resources, or related field\n- 2–3 years of experience in training facilitation and content development\n- Strong facilitation, presentation, and communication skills\n- Experience with LMS platforms and e-learning tools is a plus\n- Ability to work with diverse teams and levels of employees\n- Knowledge of adult learning principles and instructional design",
            ],

            // ── Information Technology ────────────────────────────────────────
            [
                'dept' => 'IT', 'title' => 'IT Support Specialist', 'level' => 'entry',
                'description' => "Provide technical support and assistance for hardware, software, and network issues.\n- Respond to helpdesk tickets and resolve level 1 technical issues\n- Install, configure, and maintain computers, printers, and peripheral devices\n- Troubleshoot network connectivity, software, and system errors\n- Maintain an inventory of IT equipment and licenses\n- Escalate complex issues to senior IT staff or vendors\n- Document technical procedures and user guides",
                'requirements' => "- Bachelor's degree in Information Technology, Computer Science, or related field\n- Fresh graduates with internship experience are welcome\n- Basic knowledge of Windows OS, networking, and hardware troubleshooting\n- Familiarity with Active Directory and Office 365 is an advantage\n- Good communication and customer service skills\n- CompTIA A+ or similar certification is a plus",
            ],
            [
                'dept' => 'IT', 'title' => 'Software Developer', 'level' => 'mid',
                'description' => "Design, develop, test, and maintain software applications to support business operations.\n- Analyze business requirements and translate them into technical specifications\n- Develop web or mobile applications using standard frameworks and languages\n- Write clean, well-documented, and maintainable code\n- Conduct unit testing, debugging, and code reviews\n- Collaborate with cross-functional teams on software releases\n- Participate in Agile sprints, standups, and retrospectives",
                'requirements' => "- Bachelor's degree in Computer Science, Information Technology, or related field\n- 2–3 years of experience in software development\n- Proficiency in PHP, JavaScript, Python, or Java\n- Experience with frameworks such as Laravel, React, Vue.js, or Django\n- Familiarity with Git, REST APIs, and relational databases (MySQL, PostgreSQL)\n- Strong analytical and problem-solving skills",
            ],
            [
                'dept' => 'IT', 'title' => 'Senior Software Developer', 'level' => 'senior',
                'description' => "Lead software development projects and serve as a technical mentor to junior developers.\n- Architect scalable and maintainable software systems\n- Lead code reviews and enforce development best practices\n- Collaborate with product managers and stakeholders to define technical solutions\n- Evaluate and introduce new technologies and frameworks\n- Troubleshoot and resolve complex technical issues\n- Guide junior developers and contribute to technical documentation",
                'requirements' => "- Bachelor's degree in Computer Science, Information Technology, or related field\n- At least 5 years of software development experience\n- Expert-level proficiency in one or more programming languages (PHP, Python, Java, JS)\n- Strong experience with system architecture, microservices, and CI/CD pipelines\n- Proficient in cloud platforms (AWS, GCP, or Azure) is an advantage\n- Excellent problem-solving, leadership, and mentoring skills",
            ],
            [
                'dept' => 'IT', 'title' => 'IT Manager', 'level' => 'managerial',
                'description' => "Oversee all technology operations and ensure IT infrastructure supports business objectives.\n- Manage IT team, including developers, sysadmins, and support staff\n- Develop and implement IT policies, procedures, and security protocols\n- Oversee IT infrastructure, cloud platforms, and enterprise systems\n- Manage IT budgets, vendor contracts, and technology procurement\n- Lead digital transformation and automation initiatives\n- Ensure data security, backup systems, and disaster recovery readiness",
                'requirements' => "- Bachelor's degree in Information Technology, Computer Science, or related field\n- At least 7 years of IT experience with 3 years in a management role\n- Strong knowledge of network architecture, security, and enterprise systems\n- Experience with IT governance frameworks (ITIL, ISO 27001) is an advantage\n- Excellent leadership, project management, and communication skills\n- Relevant certifications (CISSP, PMP, ITIL) are a plus",
            ],
            [
                'dept' => 'IT', 'title' => 'Network Administrator', 'level' => 'mid',
                'description' => "Maintain and optimize the company's network infrastructure for reliability and security.\n- Configure and manage routers, switches, firewalls, and VPN systems\n- Monitor network performance and respond to outages or anomalies\n- Implement and enforce network security policies\n- Manage IP addressing, DNS, DHCP, and domain systems\n- Coordinate with ISPs and vendors for connectivity and support\n- Document network diagrams, configurations, and change logs",
                'requirements' => "- Bachelor's degree in Information Technology or Computer Engineering\n- 2–4 years of experience in network administration\n- Proficiency with Cisco, MikroTik, or FortiGate network equipment\n- Strong knowledge of TCP/IP, VLAN, routing protocols (OSPF, BGP)\n- Experience with network monitoring tools (PRTG, Nagios, Zabbix)\n- CCNA or equivalent certification is required",
            ],

            // ── Finance & Accounting ──────────────────────────────────────────
            [
                'dept' => 'FIN', 'title' => 'Accounting Clerk', 'level' => 'entry',
                'description' => "Perform clerical and administrative accounting tasks to support the finance department.\n- Post daily transactions to the accounting system (AP, AR, journal entries)\n- Prepare and file supporting documents for billing and payments\n- Reconcile petty cash fund and prepare expense reports\n- Assist in the preparation of monthly financial schedules\n- Verify accuracy of invoices and purchase orders\n- File and maintain financial records and vouchers",
                'requirements' => "- Bachelor's degree in Accounting, Finance, or Accountancy\n- Fresh graduates are welcome; internship experience in accounting is an advantage\n- Knowledgeable in basic bookkeeping and accounting principles\n- Proficient in MS Excel and accounting software (QuickBooks, SAP, or similar)\n- Detail-oriented, organized, and able to meet deadlines\n- Basic understanding of BIR requirements is a plus",
            ],
            [
                'dept' => 'FIN', 'title' => 'Accountant', 'level' => 'mid',
                'description' => "Manage the company's financial records, reporting, and compliance activities.\n- Prepare monthly, quarterly, and annual financial statements\n- Handle BIR filings (VAT, withholding tax, income tax, alphalist)\n- Reconcile bank accounts, ledgers, and subsidiary books\n- Process payroll and benefits-related computations\n- Monitor accounts payable and receivable aging reports\n- Coordinate with external auditors during annual audit",
                'requirements' => "- Bachelor's degree in Accountancy; CPA license is strongly preferred\n- At least 2–3 years of general accounting experience\n- Solid knowledge of PFRS, BIR regulations, and Philippine tax law\n- Experience with accounting software (SAP, QuickBooks, Xero, or similar)\n- High attention to detail and strong analytical skills\n- Ability to work under pressure and meet strict deadlines",
            ],
            [
                'dept' => 'FIN', 'title' => 'Finance Manager', 'level' => 'managerial',
                'description' => "Lead financial planning, reporting, and compliance to support strategic decision-making.\n- Oversee preparation of financial statements and management reports\n- Develop annual budgets, financial forecasts, and variance analyses\n- Manage cash flow, working capital, and treasury functions\n- Ensure compliance with BIR, SEC, and other regulatory requirements\n- Lead external and internal audit engagements\n- Provide financial analysis and insights to senior management",
                'requirements' => "- Bachelor's degree in Accountancy; CPA is required\n- At least 6 years of accounting/finance experience with 2 years in a supervisory role\n- In-depth knowledge of PFRS, Philippine tax law, and regulatory compliance\n- Experience in budgeting, forecasting, and financial modeling\n- Strong leadership, communication, and stakeholder management skills\n- Proficiency in ERP systems (SAP, Oracle, or similar)",
            ],

            // ── Operations ────────────────────────────────────────────────────
            [
                'dept' => 'OPS', 'title' => 'Operations Associate', 'level' => 'entry',
                'description' => "Support daily operational activities and ensure efficient workflow within the department.\n- Monitor and track operational processes and service delivery metrics\n- Coordinate with internal teams to resolve operational issues\n- Prepare daily operational reports and dashboards\n- Assist in implementing process improvements and SOPs\n- Maintain records of operational transactions and activities\n- Respond to internal service requests and escalations",
                'requirements' => "- Bachelor's degree in Business Administration, Management, or related field\n- Fresh graduates are encouraged to apply\n- Strong organizational and multitasking abilities\n- Proficient in MS Office applications, especially Excel\n- Good communication and interpersonal skills\n- Analytical mindset with attention to detail",
            ],
            [
                'dept' => 'OPS', 'title' => 'Operations Supervisor', 'level' => 'mid',
                'description' => "Supervise operational teams and ensure targets, quality standards, and SLAs are met.\n- Manage day-to-day operations and allocate team workloads effectively\n- Monitor KPIs, SLA compliance, and operational performance metrics\n- Conduct team briefings, coaching sessions, and performance evaluations\n- Identify process bottlenecks and implement corrective actions\n- Coordinate cross-departmental workflows and escalation procedures\n- Prepare operational reports for management review",
                'requirements' => "- Bachelor's degree in Business Administration, Industrial Engineering, or related field\n- At least 3–4 years of operations experience with 1 year in a supervisory role\n- Strong leadership, coaching, and conflict resolution skills\n- Proven ability to manage teams and meet performance targets\n- Experience with process improvement methodologies (Lean, Six Sigma) is a plus\n- Excellent written and verbal communication skills",
            ],
            [
                'dept' => 'OPS', 'title' => 'Operations Manager', 'level' => 'managerial',
                'description' => "Lead the operations division and drive continuous improvement across all operational functions.\n- Develop and implement operational strategies, policies, and procedures\n- Oversee multiple teams and departmental functions to ensure smooth operations\n- Analyze operational data and present improvement recommendations to leadership\n- Manage resource planning, budgeting, and vendor relationships\n- Ensure compliance with quality standards, safety regulations, and SOPs\n- Drive organizational efficiency through automation and process improvement",
                'requirements' => "- Bachelor's degree in Business Administration, Industrial Engineering, or related field\n- At least 7 years of operations experience with 3 years in a managerial role\n- Proven track record in managing large teams and cross-functional projects\n- Strong analytical, decision-making, and problem-solving skills\n- Experience with ERP systems and operational analytics tools\n- Excellent leadership and stakeholder management capabilities",
            ],

            // ── Marketing & Communications ────────────────────────────────────
            [
                'dept' => 'MKT', 'title' => 'Marketing Associate', 'level' => 'entry',
                'description' => "Support the marketing team in executing campaigns, content creation, and brand activities.\n- Assist in creating and publishing digital content (social media, blog, email)\n- Monitor and report on social media engagement and website analytics\n- Support the production of marketing materials (flyers, banners, presentations)\n- Coordinate logistics for events, trade shows, and promotions\n- Conduct market and competitor research\n- Maintain marketing databases and mailing lists",
                'requirements' => "- Bachelor's degree in Marketing, Communications, Advertising, or related field\n- Fresh graduates are welcome; internship in marketing is an advantage\n- Basic knowledge of social media platforms and digital marketing tools\n- Creative mindset with good writing and communication skills\n- Familiarity with Canva, Adobe tools, or basic graphic design software\n- Analytical and results-oriented attitude",
            ],
            [
                'dept' => 'MKT', 'title' => 'Digital Marketing Specialist', 'level' => 'mid',
                'description' => "Plan, execute, and optimize digital marketing campaigns to grow online presence and drive leads.\n- Manage SEO/SEM, paid ads (Google, Meta, TikTok), and email campaigns\n- Develop and schedule social media content calendars\n- Analyze campaign performance using Google Analytics, Meta Ads Manager, etc.\n- Collaborate with designers and content creators for ad creatives\n- Manage the company website content updates and landing pages\n- Report on digital marketing KPIs and ROI to management",
                'requirements' => "- Bachelor's degree in Marketing, Communications, or related field\n- 2–3 years of hands-on digital marketing experience\n- Proficiency in Google Ads, Meta Business Suite, and SEO tools (SEMrush, Ahrefs)\n- Experience with email marketing platforms (Mailchimp, HubSpot, etc.)\n- Strong analytical skills and experience with A/B testing\n- Google Analytics and Google Ads certifications are a plus",
            ],
            [
                'dept' => 'MKT', 'title' => 'Marketing Manager', 'level' => 'managerial',
                'description' => "Lead the marketing team in developing and executing the brand strategy and marketing plans.\n- Develop annual marketing strategies, budgets, and go-to-market plans\n- Oversee digital, traditional, and content marketing campaigns\n- Manage agency partnerships, media buying, and creative production\n- Analyze market trends, customer insights, and competitive landscape\n- Collaborate with sales, product, and executive teams on growth initiatives\n- Lead, coach, and grow the marketing team",
                'requirements' => "- Bachelor's degree in Marketing, Business Administration, or related field\n- At least 6 years of marketing experience with 2 years in a managerial role\n- Proven track record managing multi-channel marketing campaigns\n- Strong strategic thinking, data analysis, and brand management skills\n- Excellent leadership, communication, and project management abilities\n- Experience with CRM and marketing automation platforms is an advantage",
            ],

            // ── Sales ─────────────────────────────────────────────────────────
            [
                'dept' => 'SALES', 'title' => 'Sales Associate', 'level' => 'entry',
                'description' => "Generate leads and support sales activities to achieve individual targets.\n- Prospect and approach potential clients through calls, visits, or digital channels\n- Present and demonstrate products or services to prospects\n- Process sales transactions, quotes, and purchase orders\n- Follow up on leads and maintain client relationships\n- Coordinate with operations and logistics for order fulfillment\n- Prepare daily and weekly sales activity reports",
                'requirements' => "- Bachelor's degree in Marketing, Business Administration, or related field\n- Fresh graduates with a passion for sales are welcome\n- Strong communication, persuasion, and customer service skills\n- Target-driven with a self-motivated and proactive attitude\n- Proficient in MS Office; experience with CRM tools is a plus\n- Ability to travel for client visits if required",
            ],
            [
                'dept' => 'SALES', 'title' => 'Sales Executive', 'level' => 'mid',
                'description' => "Drive revenue growth by acquiring new clients and expanding existing accounts.\n- Develop and execute account plans to meet or exceed sales targets\n- Build and maintain strong relationships with key clients and decision-makers\n- Prepare proposals, quotations, and contracts\n- Negotiate pricing, terms, and service agreements\n- Collaborate with marketing for lead generation campaigns\n- Track sales pipeline and report on opportunities in the CRM system",
                'requirements' => "- Bachelor's degree in Business, Marketing, or related field\n- 2–4 years of B2B or B2C sales experience\n- Proven ability to consistently meet or exceed sales targets\n- Strong negotiation, presentation, and client relationship skills\n- Experience with CRM platforms (Salesforce, HubSpot, etc.)\n- Industry knowledge in [relevant industry] is preferred",
            ],
            [
                'dept' => 'SALES', 'title' => 'Sales Manager', 'level' => 'managerial',
                'description' => "Lead the sales team to achieve revenue targets and expand the company's market presence.\n- Set individual and team sales targets and performance metrics\n- Develop sales strategies, pricing models, and revenue plans\n- Coach, mentor, and train the sales team on sales techniques and product knowledge\n- Manage key accounts, partnerships, and enterprise-level negotiations\n- Collaborate with marketing to align campaigns with sales priorities\n- Analyze sales data and present forecasts and reports to senior leadership",
                'requirements' => "- Bachelor's degree in Business Administration, Marketing, or related field\n- At least 6 years of sales experience with 2 years in a management role\n- Proven track record of driving team performance and revenue growth\n- Strong leadership, coaching, and strategic planning skills\n- Experience with CRM platforms and sales analytics tools\n- Excellent negotiation, presentation, and communication skills",
            ],

            // ── Customer Service ──────────────────────────────────────────────
            [
                'dept' => 'CSVC', 'title' => 'Customer Service Representative', 'level' => 'entry',
                'description' => "Deliver excellent customer support by resolving inquiries, complaints, and requests.\n- Handle inbound calls, emails, and chat support for customer concerns\n- Provide accurate product/service information to customers\n- Document interactions and resolutions in the customer support system\n- Escalate complex issues to supervisors or relevant departments\n- Follow up with customers to ensure resolution and satisfaction\n- Maintain a high level of professionalism and empathy in all interactions",
                'requirements' => "- Bachelor's degree or at least 2 years of college education\n- No prior experience required; BPO or customer-facing experience is an advantage\n- Excellent verbal and written communication skills in Filipino and English\n- Patient, empathetic, and customer-focused attitude\n- Good computer navigation skills and typing speed of at least 30 WPM\n- Ability to work in shifts, including weekends and holidays",
            ],
            [
                'dept' => 'CSVC', 'title' => 'Customer Service Supervisor', 'level' => 'mid',
                'description' => "Supervise the customer service team and ensure high-quality support delivery.\n- Monitor and evaluate team performance against SLA, CSAT, and FCR metrics\n- Coach and conduct regular one-on-one feedback sessions with team members\n- Handle escalated customer complaints and difficult cases\n- Develop and update customer service SOPs and scripting guides\n- Prepare daily, weekly, and monthly reports for management\n- Coordinate with other departments for complaint resolution and process improvement",
                'requirements' => "- Bachelor's degree in any field\n- At least 3 years of customer service experience with 1 year in a supervisory role\n- Strong leadership, coaching, and conflict resolution skills\n- Familiarity with helpdesk or CRM platforms (Zendesk, Freshdesk, etc.)\n- Excellent communication and problem-solving skills\n- Experience in BPO, retail, or financial services industry is an advantage",
            ],

            // ── Administration ────────────────────────────────────────────────
            [
                'dept' => 'ADMIN', 'title' => 'Administrative Assistant', 'level' => 'entry',
                'description' => "Provide general administrative and clerical support to the management and departments.\n- Manage office supplies, equipment, and facilities maintenance\n- Handle incoming and outgoing correspondence, memos, and documents\n- Schedule and coordinate meetings, appointments, and travel arrangements\n- Prepare reports, presentations, and meeting minutes\n- Assist in processing vendor billing, POs, and reimbursements\n- Maintain organized filing systems for physical and digital records",
                'requirements' => "- Bachelor's degree in Business Administration, Office Administration, or related field\n- Fresh graduates are welcome\n- Proficient in MS Office (Word, Excel, PowerPoint, Outlook)\n- Excellent organizational, time management, and communication skills\n- Trustworthy with ability to handle confidential information\n- Professional appearance and customer-facing demeanor",
            ],
            [
                'dept' => 'ADMIN', 'title' => 'Executive Assistant', 'level' => 'mid',
                'description' => "Provide high-level administrative and secretarial support to the executive team.\n- Manage the executive's calendar, scheduling, and correspondence\n- Arrange domestic and international travel, accommodations, and itineraries\n- Prepare board presentations, executive reports, and briefing materials\n- Act as liaison between the executive office and internal/external stakeholders\n- Handle confidential information and sensitive matters with discretion\n- Coordinate special projects and executive-level events",
                'requirements' => "- Bachelor's degree in Business Administration, Secretarial Administration, or related field\n- 3–5 years of experience supporting C-level executives\n- Exceptional organizational, multitasking, and prioritization skills\n- Excellent written and verbal communication skills\n- High level of professionalism, discretion, and confidentiality\n- Proficient in MS Office Suite and familiar with project management tools",
            ],

            // ── Legal & Compliance ────────────────────────────────────────────
            [
                'dept' => 'LEGAL', 'title' => 'Compliance Officer', 'level' => 'mid',
                'description' => "Ensure the organization complies with legal, regulatory, and internal policy requirements.\n- Monitor changes in laws and regulations applicable to the business\n- Develop, update, and implement compliance policies and procedures\n- Conduct internal compliance audits and risk assessments\n- Provide compliance training and awareness to employees\n- Handle regulatory filings and government agency correspondence\n- Investigate and report compliance violations or irregularities",
                'requirements' => "- Bachelor's degree in Law, Business Administration, Finance, or related field\n- 2–4 years of experience in compliance, audit, or legal functions\n- Strong understanding of applicable Philippine regulations (SEC, BSP, DOLE, BIR, etc.)\n- Analytical mindset and attention to detail\n- Excellent report writing and communication skills\n- LLB or passing the bar is an advantage",
            ],
            [
                'dept' => 'LEGAL', 'title' => 'Corporate Lawyer', 'level' => 'senior',
                'description' => "Provide legal counsel and handle corporate legal matters to protect the company's interests.\n- Draft, review, and negotiate contracts, agreements, and legal documents\n- Advise management on legal risks, corporate governance, and regulatory matters\n- Handle litigation, labor cases, and regulatory proceedings\n- Coordinate with external law firms and government agencies\n- Ensure corporate secretarial compliance (SEC filings, board resolutions, etc.)\n- Conduct legal research and prepare legal opinions",
                'requirements' => "- Bachelor of Laws (LLB) or Juris Doctor (JD); must be a member of the Philippine Bar\n- At least 4–5 years of legal practice, preferably in corporate or labor law\n- Strong contract drafting, negotiation, and litigation skills\n- Excellent legal research, writing, and analytical abilities\n- Experience in SEC, DOLE, NLRC, or other regulatory proceedings\n- High level of professionalism, ethics, and attention to detail",
            ],

            // ── Executive Office ──────────────────────────────────────────────
            [
                'dept' => 'EXEC', 'title' => 'Chief Executive Officer', 'level' => 'executive',
                'description' => "Provide overall strategic leadership and direction for the organization.\n- Define and execute the company's vision, mission, and strategic objectives\n- Lead the executive team and make high-impact organizational decisions\n- Build and maintain relationships with investors, partners, and key stakeholders\n- Drive company culture, values, and performance excellence\n- Ensure financial health, operational efficiency, and sustainable growth\n- Report to the Board of Directors on company performance and strategic plans",
                'requirements' => "- Bachelor's degree required; MBA or relevant advanced degree preferred\n- At least 10 years of progressive leadership experience with 5 years in a C-suite or executive role\n- Proven track record of driving organizational growth and transformation\n- Exceptional strategic thinking, leadership, and stakeholder management capabilities\n- Strong financial acumen and business development expertise\n- Excellent communication, negotiation, and public representation skills",
            ],
            [
                'dept' => 'EXEC', 'title' => 'Chief Operating Officer', 'level' => 'executive',
                'description' => "Oversee company-wide operational functions and translate strategic goals into execution.\n- Partner with the CEO to develop and implement operational strategies\n- Direct the heads of all operational departments to ensure alignment and efficiency\n- Monitor key business metrics and lead performance reviews\n- Oversee resource planning, process optimization, and cross-functional projects\n- Build scalable operational frameworks to support business growth\n- Serve as acting CEO in the absence of the Chief Executive",
                'requirements' => "- Bachelor's degree in Business, Engineering, or related field; MBA is preferred\n- At least 10 years of senior leadership experience\n- Strong operational expertise across multiple business functions\n- Exceptional organizational, leadership, and decision-making skills\n- Experience managing large teams and complex business environments\n- Excellent communication and executive stakeholder management skills",
            ],
        ];

        $counter = DB::table('positions')->max('id') ?? 0;
        foreach ($positions as $pos) {
            $deptId = $deptIds[$pos['dept']] ?? null;
            if (! $deptId) continue;

            $counter++;
            $code = 'POS-' . str_pad($counter, 4, '0', STR_PAD_LEFT);

            DB::table('positions')->updateOrInsert(
                ['title' => $pos['title'], 'department_id' => $deptId],
                [
                    'code'         => $code,
                    'level'        => $pos['level'],
                    'description'  => $pos['description'],
                    'requirements' => $pos['requirements'],
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]
            );
        }
    }
}
