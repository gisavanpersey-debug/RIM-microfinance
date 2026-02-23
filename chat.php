<?php
// ai/chat.php
header('Content-Type: application/json');

// Get the JSON input
$input = json_decode(file_get_contents('php://input'), true);
$message = strtolower(trim($input['message']));

// RIM plc Comprehensive Knowledge Base
$responses = [
    // Basic Information (5)
    'what is rim' => "🏦 **RIM plc (Réseau Interdiocésain de Microfinance)** is a microfinance institution in Rwanda established on May 6, 2004.\n\n• Created by: 9 Catholic dioceses of Rwanda, Caritas Rwanda, and SAHAM Ltd\n• Licensed by: National Bank of Rwanda\n• Headquarters: Centenary House, Kigali\n• Mission: To enhance human dignity through financial inclusion",
    
    'history' => "📅 **History of RIM plc:**\n\n• 2000: NKUNGANIRE program launched in Kigali Archdiocese\n• 2004: Official establishment of RIM plc (May 6)\n• 2005-2010: Expansion to all 9 dioceses\n• 2011: Licensed as deposit-taking microfinance institution\n• 2015: Introduction of mobile banking (*514#)\n• 2020: Digital transformation initiative\n\nToday, RIM serves hundreds of thousands of clients across Rwanda.",
    
    'mission' => "🎯 **Our Mission & Vision:**\n\n**Mission:** To enhance human dignity by helping people save money and access loans that improve their lives.\n\n**Vision:** To become one of the most efficient and widely-networked microfinance institutions in Rwanda, recognized for excellence and social impact.\n\n**Values:** Integrity, Solidarity, Excellence, Transparency, Customer Focus",
    
    'services' => "💰 **RIM plc Services:**\n\n**1. Savings Products:**\n• Regular Savings Accounts\n• Fixed-term Savings\n• Youth Accounts (no fees)\n• Group Savings\n\n**2. Loan Products:**\n• Agricultural Loans\n• Business/Trading Loans\n• Education Loans\n• Housing Loans\n• Equipment Purchase\n• Salary-Based Loans\n\n**3. Other Services:**\n• Mobile Banking (*514#)\n• Health Insurance\n• Money Transfers",
    
    'branches' => "📍 **RIM plc Branches:**\n\n**Head Office:** Centenary House, KN 4 Avenue 8, Kigali\n\n**Main Branches (11):**\n• Kigali\n• Butare\n• Byumba\n• Cyangugu\n• Gikongoro\n• Kibungo\n• Kibuye\n• Nyundo\n• Ruhengeri\n• Gitarama\n• Karongi\n\n**Sub-branches:** Over 30 locations nationwide",
    
    // Products & Services (10)
    'savings account' => "💵 **Savings Accounts at RIM:**\n\n**1. Regular Savings Account:**\n• Minimum balance: 5,000 RWF\n• Interest rate: Competitive rates\n• Access: Anytime withdrawal\n\n**2. Fixed-term Savings:**\n• Terms: 3, 6, 12 months\n• Higher interest rates\n• Guaranteed returns\n\n**3. Youth Account:**\n• For ages 0-25\n• No account fees\n• Parent/guardian supervision\n• Financial education included",
    
    'loan requirements' => "📋 **Loan Requirements:**\n\n**Individual Loans:**\n• Valid national ID\n• Passport photos (2)\n• Proof of income\n• Bank statements (3 months)\n• Guarantor(s)\n• Business plan (for business loans)\n\n**Group Loans:**\n• Group of 5-15 members\n• Group guarantee\n• Joint liability\n• Simplified documentation",
    
    'agriculture loan' => "🌾 **Agricultural Loans:**\n\n**Purpose:**\n• Crop farming\n• Livestock rearing\n• Farm equipment\n• Irrigation systems\n• Fertilizers and seeds\n\n**Features:**\n• Flexible repayment (harvest-based)\n• Seasonal payment plans\n• Technical assistance included\n• Partnership with MINAGRI\n\n**Amount:** Up to 5,000,000 RWF",
    
    'business loan' => "💼 **Business/Trading Loans:**\n\n**For:**\n• Small businesses\n• Cooperatives\n• Individual traders\n• Startups\n\n**Amount:** 100,000 - 20,000,000 RWF\n**Repayment:** 3-24 months\n**Rate:** Competitive interest rates\n\n**BDF Guarantee:** Available for eligible businesses",
    
    'education loan' => "📚 **Education Loans:**\n\n**Coverage:**\n• School fees\n• University tuition\n• Professional training\n• School materials\n• Study abroad programs\n\n**Features:**\n• Grace period during studies\n• Parent/student joint application\n• Competitive rates\n• Up to 5,000,000 RWF",
    
    'housing loan' => "🏠 **Housing Loans:**\n\n**Purpose:**\n• Home construction\n• Renovation\n• Extension\n• Purchase of building materials\n\n**Amount:** Up to 15,000,000 RWF\n**Term:** Up to 60 months\n**Rate:** Special housing rates",
    
    'mobile banking' => "📱 **Mobile Banking - *514#:**\n\n**Services Available:**\n• Check balance\n• Transfer money\n• Loan applications\n• Account statements\n• Bill payments\n• Airtime purchase\n\n**How to use:**\n1. Dial *514#\n2. Follow menu prompts\n3. Enter PIN\n4. Select service\n\n**Available on:** MTN and Airtel",
    
    'interest rates' => "📊 **Interest Rates:**\n\n**Savings Accounts:**\n• Regular savings: 3-5% p.a.\n• Fixed-term: 6-10% p.a.\n\n**Loans:**\n• Salary loans: from 12% p.a.\n• Business loans: from 15% p.a.\n• Agriculture: from 14% p.a.\n• Group loans: from 16% p.a.\n\n*Rates subject to change. Contact branch for current rates.*",
    
    'nkunganire' => "🌟 **NKUNGANIRE Program:**\n\nLaunched in November 2000 in the Archdiocese of Kigali, NKUNGANIRE is the pioneering microfinance program that led to the creation of RIM plc.\n\n**Key Features:**\n• Community-based approach\n• Group lending methodology\n• Solidarity guarantees\n• Financial education\n• Women empowerment\n\n**Success:** This model was replicated across all 9 dioceses, forming the foundation of RIM's network.",
    
    'bdf guarantee' => "🛡️ **BDF (Business Development Fund) Guarantee:**\n\nRIM partners with BDF to help clients without sufficient collateral:\n\n**Benefits:**\n• Up to 50% guarantee on loans\n• Reduced collateral requirements\n• Access to larger loan amounts\n• Lower interest rates\n\n**Eligibility:** SMEs, cooperatives, agribusinesses",
    
    // Eligibility & Requirements (5)
    'who can join' => "👥 **Eligibility to join RIM:**\n\n**Individuals:**\n• Rwandan citizens or residents\n• Valid ID\n• Minimum age: 18 years (21 for loans)\n• Youth accounts: 0-25 years (parent/guardian)\n\n**Groups:**\n• Registered cooperatives\n• Savings groups\n• Village banks\n• Associations\n\n**Businesses:**\n• Registered businesses\n• SMEs\n• Agribusinesses\n• Cooperatives",
    
    'documents needed' => "📄 **Required Documents:**\n\n**For Account Opening:**\n1. National ID or Passport\n2. Passport photos (2)\n3. Proof of residence\n4. Tax ID (for businesses)\n5. Registration certificate (groups)\n\n**For Loans (additional):**\n1. Proof of income\n2. Bank statements (3 months)\n3. Business plan\n4. Guarantor documents\n5. Collateral documents",
    
    'opening hours' => "⏰ **Branch Hours:**\n\n**Weekdays:**\n• Monday - Friday: 8:00 AM - 5:00 PM\n• Cash services: 8:30 AM - 4:00 PM\n\n**Saturdays:**\n• Selected branches: 9:00 AM - 1:00 PM\n\n**Sundays & Holidays:** Closed\n\n**Mobile Banking:** 24/7 via *514#",
    
    'minimum balance' => "💰 **Minimum Balance Requirements:**\n\n• Regular Savings: 5,000 RWF\n• Youth Account: 1,000 RWF\n• Group Account: 10,000 RWF\n• Fixed-term: 50,000 RWF minimum\n\n**No monthly maintenance fees** on basic savings accounts!",
    
    'age requirement' => "🎂 **Age Requirements:**\n\n**Savings Accounts:**\n• Youth account: 0-25 years (with parent/guardian)\n• Regular account: 18+ years\n\n**Loan Applications:**\n• Individual loans: 21-65 years\n• Group loans: 21-65 years\n• Youth loans: 21+ with guarantor\n\n**Maximum age at loan maturity:** 70 years",
    
    // Social Impact (5)
    'social impact' => "🤝 **RIM's Social Impact:**\n\n**Key Achievements:**\n• 200,000+ active clients\n• 30,000+ women entrepreneurs supported\n• 15,000+ youth accounts opened\n• 10,000+ agricultural loans disbursed\n• 5,000+ education loans granted\n• 100+ cooperatives financed\n\n**Impact Areas:**\n✓ Poverty reduction\n✓ Women empowerment\n✓ Youth employment\n✓ Rural development\n✓ Financial inclusion",
    
    'women empowerment' => "👩‍🌾 **Women Empowerment Programs:**\n\n**Dedicated Products:**\n• Women Entrepreneur Loan\n• Group loans for women associations\n• Business training programs\n\n**Achievements:**\n• 60% of clients are women\n• 45% of loans go to women-led businesses\n• 500+ women's groups supported\n\n**Partners:** MINAGRI, BDF, local NGOs",
    
    'youth programs' => "🧑‍🎓 **Youth Programs:**\n\n**Youth Account Features:**\n• No account fees\n• Free financial education\n• Parental controls\n• Online banking access\n• Savings challenges\n\n**Youth Loans:**\n• Startup loans (21+)\n• Education loans\n• Skills training financing\n\n**Partnerships:** Ministry of Youth, TVET schools",
    
    'rural development' => "🌱 **Rural Development:**\n\n**Initiatives:**\n• 70% of branches in rural areas\n• Agricultural loan specialists\n• Mobile banking agents in remote areas\n• Farmer training programs\n• Village savings groups\n\n**Impact:**\n• 150,000+ rural clients\n• 8,000+ farming families supported\n• 20+ districts covered",
    
    'financial inclusion' => "📈 **Financial Inclusion Commitment:**\n\n**RIM's Role:**\n• Serving unbanked populations\n• Low minimum balances\n• Simplified documentation\n• Group lending methodology\n• Mobile banking access\n\n**By 2025 Target:**\n• 500,000 active clients\n• 50 branches nationwide\n• 1,000 mobile agents\n• 80% digital transactions",
    
    // Technical Support (5)
    'forgot password' => "🔐 **Forgot Mobile Banking Password?**\n\n**Reset Methods:**\n1. Visit any RIM branch with ID\n2. Call customer service: +250 788 123 456\n3. Email: support@rimplc.rw\n4. Dial *514# and select 'Reset PIN'\n\n**Branch Reset:**\n• Takes 5 minutes\n• Free service\n• New PIN issued immediately",
    
    'lost card' => "💳 **Lost or Stolen Card?**\n\n**Immediate Actions:**\n1. Call +250 780 423 542 (24/7)\n2. Visit nearest branch\n3. Block via *514# (menu option 9)\n\n**Replacement:**\n• Fee: 5,000 RWF\n• Processing: 3 working days\n• Temporary card available\n\n**Zero liability** for unauthorized transactions reported within 24 hours",
    
    'transaction failed' => "❌ **Transaction Failed - Troubleshooting:**\n\n**Common Causes:**\n1. Insufficient balance\n2. Network issues\n3. Incorrect PIN\n4. Daily limit exceeded\n5. System maintenance\n\n**Solutions:**\n• Check balance via *514#\n• Wait 5 minutes, try again\n• Visit branch if persistent\n• Call support: +250 780 423 542",
    
    'daily limits' => "📊 **Transaction Limits:**\n\n**Mobile Banking (*514#):**\n• Transfer: 500,000 RWF/day\n• Withdrawal: 300,000 RWF/day\n• Balance inquiry: Unlimited\n\n**ATM Withdrawals:**\n• RIM ATM: 500,000 RWF/day\n• Other ATMs: 300,000 RWF/day\n\n**Branch Transactions:**\n• Withdrawal: No limit\n• Deposit: No limit\n\n*Limits can be adjusted at your branch*",
    
    'account statement' => "📋 **Get Your Account Statement:**\n\n**Methods:**\n1. *514# (mini-statement, 5 transactions)\n2. Any RIM branch (printed)\n3. Email request (PDF)\n4. Mobile App (full history)\n\n**Fees:**\n• Mini-statement: Free\n• Printed statement: 1,000 RWF\n• E-statement: Free\n\n**Statement Period:** Up to 12 months",
    
    // Fees & Charges (5)
    'account fees' => "💵 **Account Fees:**\n\n**FREE Services:**\n• Account opening\n• Monthly maintenance\n• Balance inquiry\n• Mobile banking registration\n• Mini-statements\n\n**Paid Services:**\n• Card replacement: 5,000 RWF\n• Printed statement: 1,000 RWF\n• Cheque book: 2,000 RWF\n• Transfer fees: 100-500 RWF\n\n**Youth Account:** All services FREE!",
    
    'transfer fees' => "💸 **Transfer Fees:**\n\n**RIM to RIM:**\n• Same branch: FREE\n• Other branch: 100 RWF\n\n**RIM to Other Banks:**\n• Up to 100,000: 300 RWF\n• 100,001-500,000: 500 RWF\n• Above 500,000: 0.1%\n\n**Mobile Money (MTN/Airtel):**\n• Sending: 200 RWF\n• Receiving: FREE",
    
    'loan fees' => "💰 **Loan Fees:**\n\n**Processing Fee:**\n• 1% of loan amount (max 50,000 RWF)\n\n**Insurance Fee:**\n• 0.5% of loan amount\n• Covers death/disability\n\n**Late Payment Penalty:**\n• 2% per month on overdue amount\n\n**Early Repayment:**\n• No penalty after 6 months\n• Interest refund for remaining period",
    
    'card fees' => "💳 **Card Fees:**\n\n**Initial Card:**\n• First card: FREE\n\n**Replacement:**\n• Lost/Stolen: 5,000 RWF\n• Damaged: 3,000 RWF\n• Expired renewal: FREE\n\n**Annual Fee:**\n• Regular card: 2,000 RWF\n• Premium card: 5,000 RWF\n\n**ATM Usage:**\n• RIM ATM: FREE\n• Other bank ATM: 500 RWF/withdrawal",
    
    'inactivity fee' => "⚠️ **Dormant Account Policy:**\n\n**Definition:**\n• No transaction for 12 months\n\n**Fees:**\n• Months 1-12: No fee\n• Months 13-24: 500 RWF/month\n• Months 25+: 1,000 RWF/month\n\n**Reactivation:**\n• Make any transaction\n• Visit branch with ID\n• FREE reactivation",
    
    // Contact & Support (5)
    'contact' => "📞 **Contact RIM plc:**\n\n**Head Office:**\nCentenary House, KN 4 Avenue 8\nKigali, Rwanda\n\n**Phone:**\n• +250 780 423 542\n• +250 788 301 234\n\n**Email:**\n• info@rimplc.rw\n• support@rimplc.rw\n• loans@rimplc.rw\n\n**Social Media:**\n• Facebook: @RIMplc\n• Twitter: @RIM_Rwanda\n• LinkedIn: RIM plc",
    
    'customer service' => "🤝 **Customer Service:**\n\n**Support Channels:**\n• Call Center: +250 780 423 542\n• WhatsApp: +250 788 301 234\n• Email: support@rimplc.rw\n• In-branch: All locations\n• Web: www.rimplc.rw/contact\n\n**Hours:**\n• Phone: 7 AM - 9 PM daily\n• WhatsApp: 24/7\n• Branch: 8 AM - 5 PM (Mon-Fri)",
    
    'complaint' => "📝 **File a Complaint:**\n\n**Step 1 - Branch Level:**\n• Speak to branch manager\n• Complete complaint form\n• Response within 48 hours\n\n**Step 2 - Customer Service:**\n• Email: complaints@rimplc.rw\n• Call: +250 780 423 542\n• Response within 24 hours\n\n**Step 3 - National Bank:**\n• If unresolved after 7 days\n• Email: complaints@bnr.rw\n• Hotline: 3070",
    
    'lost password' => "🔑 **Lost Mobile Banking Password:**\n\n**Instant Reset:**\n1. Dial *514#\n2. Select 'Forgot PIN'\n3. Verify ID number\n4. Enter new PIN\n5. Confirm PIN\n\n**Branch Reset:**\nVisit any branch with national ID\n\n**Security:**\n• PIN encrypted\n• 3 attempts lockout\n• Reset requires ID verification",
    
    'technical support' => "🛠️ **Technical Support:**\n\n**Mobile Banking Issues:**\n• *514# not working: Try manual dial\n• App not loading: Clear cache\n• Transaction error: Note error code\n\n**Contact Tech Support:**\n• Email: tech@rimplc.rw\n• Phone: +250 788 123 456\n• Hours: 7 AM - 9 PM\n\n**Response Time:** Within 2 hours"
];

// Default response
$default_response = "🤖 Thank you for your question about RIM plc.\n\nI can help you with:\n• Company history & background\n• Savings and loan products\n• Branch locations\n• Requirements and fees\n• Mobile banking (*514#)\n• Social impact programs\n• Technical support\n\nPlease try asking about specific topics above, or contact our customer service at +250 780 423 542 for immediate assistance.\n\n**What would you like to know?**";

// Find the best matching response
$best_match = null;
$highest_similarity = 0;

foreach ($responses as $key => $response) {
    similar_text($message, $key, $similarity);
    if ($similarity > $highest_similarity) {
        $highest_similarity = $similarity;
        $best_match = $response;
    }
    
    // Check if key phrase is in message
    if (strpos($message, $key) !== false) {
        $best_match = $response;
        break;
    }
}

// Return the response
echo json_encode([
    'response' => $best_match ?? $default_response,
    'timestamp' => date('Y-m-d H:i:s')
]);