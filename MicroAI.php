<?php
class MicroAI {
    private $conn;
    private $session_id;
    
    public function __construct($db) {
        $this->conn = $db;
        $this->session_id = session_id();
    }
    
    public function processMessage($message) {
        $message = trim(strtolower($message));
        
        if (empty($message)) {
            return "Please enter your question about RIM Ltd or financial services.";
        }
        
        // Check for greetings
        if (preg_match('/^(hi|hello|hey|good morning|good afternoon|good evening)/', $message)) {
            return "Hello! Welcome to RIM Ltd's Micro AI assistant. I can help you with information about our history, microfinance services, and financial products. How may I assist you today?";
        }
        
        // Check for thank you
        if (preg_match('/thank|thanks|thank you/', $message)) {
            return "You're welcome! Is there anything else you'd like to know about RIM Ltd or our microfinance services?";
        }
        
        // Check for goodbye
        if (preg_match('/bye|goodbye|exit|quit|see you/', $message)) {
            return "Goodbye! Thank you for choosing RIM Ltd. We're committed to enhancing human dignity through microfinance. Come back anytime!";
        }
        
        // RIM Ltd History & Information Responses
        if (preg_match('/what is rim|about rim|tell me about rim/', $message)) {
            return "RIM Ltd (Réseau Interdiocésain de Microfinance) is Rwanda's leading interdiocesan microfinance institution. It was established by the Catholic Church in Rwanda to operationalize its commitment to the integral development of the human person through microfinance services. Our mission is to enhance human dignity by providing accessible financial services to communities across Rwanda.";
        }
        
        if (preg_match('/history of rim|when was rim founded|establishment of rim/', $message)) {
            return "Here's the complete history of RIM Ltd:\n\n📜 **Founding Vision**:\nThe Catholic Church in Rwanda, committed to ensuring the holistic development of humanity through development structures, decided to focus its efforts on the microfinance sector.\n\n🤝 **Establishment**:\nWithin this framework, the nine Catholic dioceses of Rwanda, Caritas Rwanda, and SAHAM Ltd established the Interdiocesan Microfinance Network (RIM Ltd) with the mission of enhancing human dignity.\n\n🚀 **Evolution**:\nRIM Ltd is the result and culmination of several stages of institutional development of microfinance projects and parish development funds.\n\n1️⃣ **1998**: Microfinance activities began as a Poverty Lending Pilot Project, technically and financially supported by Catholic Relief Services (CRS) in the Archdiocese of Kigali.\n\n2️⃣ **November 2000**: The successful experience of this project led to the creation of a microfinance program called NKUNGANIRE.\n\n3️⃣ **Expansion**: Following the Nkunganire model, similar programs were launched in seven other dioceses: Gitarama, Butare, Gikongoro, Nyundo, Ruhengeri, Byumba, and Kibungo.";
        }
        
        if (preg_match('/who (started|founded|created|established) rim|founders of rim/', $message)) {
            return "RIM Ltd was founded through the collaborative effort of:\n\n✝️ **The Nine Catholic Dioceses of Rwanda**:\n• Archdiocese of Kigali\n• Diocese of Gitarama\n• Diocese of Butare\n• Diocese of Gikongoro\n• Diocese of Nyundo\n• Diocese of Ruhengeri\n• Diocese of Byumba\n• Diocese of Kibungo\n\n❤️ **Caritas Rwanda**:\nThe humanitarian and development arm of the Catholic Church in Rwanda.\n\n🏦 **SAHAM Ltd**:\nProviding technical expertise in microfinance operations.\n\n🤝 **Catholic Relief Services (CRS)**:\nProvided initial technical and financial support for the pilot project in 1998.";
        }
        
        if (preg_match('/mission of rim|purpose of rim|why rim exists/', $message)) {
            return "🎯 **Mission of RIM Ltd**:\nTo enhance human dignity by providing microfinance services that support the integral development of the human person.\n\n🌟 **Our Core Values**:\n1. Human Dignity: Every person deserves respect and opportunity\n2. Integrity: Transparent and ethical operations\n3. Solidarity: Community-focused approach\n4. Excellence: Professional service delivery\n5. Sustainability: Long-term impact and growth";
        }
        
        if (preg_match('/nkunganire|nku nganire/', $message)) {
            return "🌱 **NKUNGANIRE Program**:\n\n'NKUNGANIRE' means 'Save me' or 'Help me' in Kinyarwanda. This was the groundbreaking microfinance program launched in November 2000 that transformed the initial pilot project into a sustainable model.\n\n**Key Achievements**:\n• Demonstrated viability of parish-based microfinance\n• Built community trust in formal savings systems\n• Created a replicable model for other dioceses\n• Empowered thousands of families through access to credit\n\nThe success of NKUNGANIRE proved that the Catholic Church could effectively deliver microfinance services while maintaining its social mission.";
        }
        
        if (preg_match('/catholic church and rim|church role in rim|religious aspect/', $message)) {
            return "⛪ **Catholic Church's Role in RIM Ltd**:\n\nThe Catholic Church established RIM Ltd as a concrete expression of its social teaching, particularly:\n\n📖 **Catholic Social Teaching Principles**:\n• Human Dignity: Every person has inherent worth\n• Common Good: Services that benefit all\n• Solidarity: Standing with the poor\n• Subsidiarity: Local empowerment\n• Preferential Option for the Poor: Prioritizing those in need\n\n🤲 **Church's Contribution**:\n• Moral and ethical foundation\n• Extensive parish network\n• Community trust and credibility\n• Holistic development approach\n• Long-term commitment to communities";
        }
        
        if (preg_match('/dioceses involved|nine dioceses|which dioceses/', $message)) {
            return "🗺️ **Dioceses Served by RIM Ltd**:\n\nRIM Ltd serves communities across all nine Catholic dioceses of Rwanda:\n\n1. **Archdiocese of Kigali** (Founding diocese)\n2. **Diocese of Gitarama**\n3. **Diocese of Butare**\n4. **Diocese of Gikongoro**\n5. **Diocese of Nyundo**\n6. **Diocese of Ruhengeri**\n7. **Diocese of Byumba**\n8. **Diocese of Kibungo**\n9. **Diocese of Cyangugu** (added later)\n\nEach diocese operates programs tailored to local needs while maintaining the core RIM Ltd model.";
        }
        
        if (preg_match('/services offered|products|what does rim offer/', $message)) {
            return "💼 **Services Offered by RIM Ltd**:\n\n💰 **Savings Products**:\n• Individual Savings Accounts\n• Group Savings (Solidarity Groups)\n• Youth Savings Programs\n• Women's Savings Circles\n• Target Savings for specific goals\n\n💳 **Loan Products**:\n• Small Business Loans\n• Agricultural Loans\n• Education Loans\n• Housing Improvement Loans\n• Emergency Loans\n• Microloans for startups\n\n📊 **Additional Services**:\n• Financial Literacy Training\n• Business Development Services\n• Insurance Products\n• Money Transfer Services\n• Mobile Banking Access\n• Parish-based Banking Points";
        }
        
        if (preg_match('/crs|catholic relief services/', $message)) {
            return "🌍 **Catholic Relief Services (CRS)**:\n\nCRS played a crucial role in RIM Ltd's foundation:\n\n• **1998**: Provided technical and financial support for the initial Poverty Lending Pilot Project in Kigali Archdiocese\n• **Expertise**: Shared international microfinance best practices\n• **Capacity Building**: Trained local staff and managers\n• **Seed Funding**: Initial capital to launch operations\n\nCRS's support helped transform a small pilot into a sustainable national microfinance network.";
        }
        
        if (preg_match('/caritas rwanda/', $message)) {
            return "❤️ **Caritas Rwanda**:\n\nCaritas Rwanda, the development and humanitarian arm of the Catholic Church in Rwanda, is a founding partner of RIM Ltd. Their role includes:\n\n• **Social Mission Alignment**: Ensuring services remain focused on human dignity\n• **Community Mobilization**: Leveraging parish networks for outreach\n• **Holistic Approach**: Integrating microfinance with other development programs\n• **Advocacy**: Promoting policies that support microfinance clients";
        }
        
        if (preg_match('/saham ltd/', $message)) {
            return "🏦 **SAHAM Ltd**:\n\nSAHAM Ltd brought essential financial expertise to the RIM Ltd partnership:\n\n• **Technical Expertise**: Microfinance operations and management\n• **Financial Systems**: Established robust accounting and reporting systems\n• **Risk Management**: Developed credit assessment and monitoring frameworks\n• **Professional Standards**: Ensured compliance with financial regulations\n\nThis partnership combined the Church's social mission with professional financial management.";
        }
        
        if (preg_match('/achievements|impact|success stories/', $message)) {
            return "🏆 **RIM Ltd Achievements & Impact**:\n\n• **National Reach**: Services across all 9 dioceses\n• **Thousands Served**: Reached countless families since 1998\n• **Poverty Reduction**: Transformed lives through financial inclusion\n• **Women Empowerment**: Special focus on women entrepreneurs\n• **Youth Engagement**: Financial services for young people\n• **Community Development**: Strengthened parish communities\n• **Sustainable Model**: Built a self-sustaining microfinance network\n• **Award Recognition**: Received recognition for innovative microfinance solutions";
        }
        
        if (preg_match('/contact rim|where is rim|branches|locations/', $message)) {
            return "📍 **Contact RIM Ltd**:\n\nRIM Ltd serves communities through:\n\n• **Head Office**: Located in Kigali\n• **Diocesan Offices**: In each of the 9 dioceses\n• **Parish Banking Points**: Local access points in parishes\n• **Mobile Services**: Reaching remote communities\n\nFor specific branch locations and contact details, please visit our website or contact our head office in Kigali.";
        }
        
        // General financial topics with RIM context
        $generalTopics = [
            'interest' => "💹 **Interest at RIM Ltd**:\nWe offer competitive interest rates that balance affordability with sustainability. Our rates are designed to:\n• Cover operational costs\n• Build reserves for future lending\n• Remain accessible to low-income clients\n• Support our social mission\n\nSpecific rates vary by product and are available at any branch.",
            
            'save|saving' => "💰 **Saving with RIM Ltd**:\nWe make saving easy and rewarding:\n\n1. **Start Small**: Begin with any amount\n2. **Save Regularly**: Develop the habit\n3. **Choose Goals**: Education, business, housing\n4. **Join Groups**: Community accountability\n5. **Earn Interest**: Watch your money grow\n\nOur parish-based approach brings banking closer to you!",
            
            'loan' => "📝 **Loans from RIM Ltd**:\nWe offer various loan products:\n\n**Requirements**:\n• RIM membership\n• Regular savings history\n• Clear purpose for funds\n• Group guarantee (for some loans)\n\n**Benefits**:\n• Community-based assessment\n• Flexible repayment terms\n• Business training included\n• No excessive collateral requirements",
            
            'microfinance' => "🌱 **Microfinance at RIM Ltd**:\nMicrofinance is providing financial services to those excluded from traditional banking. RIM Ltd's approach:\n\n• **Parish-Based**: Using existing church structures\n• **Holistic**: Beyond money to human development\n• **Community-Focused**: Groups supporting each other\n• **Sustainable**: Building long-term capacity\n• **Dignity-Centered**: Respecting each client's worth",
            
            'financial inclusion' => "🤝 **Financial Inclusion at RIM Ltd**:\nWe believe everyone deserves access to financial services. Our approach:\n\n• **Geographic Reach**: Serving remote areas through parishes\n• **Affordable Services**: Minimal fees and requirements\n• **Education First**: Financial literacy before products\n• **Cultural Sensitivity**: Respecting local traditions\n• **Gender Focus**: Empowering women financially"
        ];
        
        foreach ($generalTopics as $keyword => $response) {
            if (stripos($message, $keyword) !== false) {
                return $response;
            }
        }
        
        // Default response
        return "I'm Micro AI, your assistant for RIM Ltd information. I can help you with:\n\n📜 **History**: Founding, evolution, key milestones\n🤝 **Founders**: Dioceses, Caritas, SAHAM, CRS\n💼 **Services**: Savings, loans, training programs\n🌟 **Mission**: Enhancing human dignity\n📍 **Operations**: Diocesan network and reach\n\nWhat would you like to know about RIM Ltd?";
    }
}
?>