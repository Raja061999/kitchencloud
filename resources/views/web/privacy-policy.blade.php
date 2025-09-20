@extends('layouts.web.web')
@section('main_content')
<style>
@import url('asset/css/main/bootstrap.min.css');
@import url('asset/css/main/animate.min.css');
@import url('asset/css/main/fonts.css');
@import url('asset/css/main/main.css');

#contents{
    padding: var(--padding);
}
.container{
  padding: 0 30px 20px;
  color: #FFFFFF;
}
.privacy_policy{
    padding: 15px 0;
    color: var(--primary-color);
    text-align: center;
}
.cookies{
    color: var(--primary-color);
    cursor: pointer;
}
.second_header{
    color: var(--primary-color);
    margin-top: 25px;
}
.bg_nav {
    position: inherit!important;
    top: 20px;
    left: 0;
    right: 0;
    z-index: 99;
    padding: 0;
}
.first_para {
        text-align: justify;
    }

</style>
 <section id="contents" class="show_cont">
        <div class="container">
            <div class="row">
                <h2 class="mobile_back privacy_policy" ><span class="back_to_page"></span>PRIVACY POLICY</h2>
                <div class="help_contain">
                     <div class='first'>
                        <p class='first_para'>We value the trust you place in us and recognize the importance Of
                            secure transactions and information privacy. This Privacy Policy describes how
                            Lets dine Internet Private Limited and its affiliates (collectively <span style="font-weight: bold;">"Lets dine, we,
                            our, us"</span>)collect, use, share or otherwise process your personal information
                            through Lets dine website
                            <a href="https://ld.zetoo.in" class="cookies">https://ld.zetoo.in</a>, its mobile application, and m-site (hereinafter referred to as
                            the <span style="font-weight: bold;">"Platform"</span>).</p>
                        <p class='first_para'>While you may be able to browse certain sections of the Platform
                            without registering with us, however, please note we do not offer any product or
                            service under this Platform outside India. Your personal information will primarily be
                            stored and processed in India and may have data protection laws
                            that are different from those that apply in the country in which you are located. By
                            visiting this Platform, providing your information or availing out
                            product/service, you expressly agree to be bound by the terms and conditions of this Privacy
                            Policy, the Terms of Use and the applicable
                            service/product terms and conditions, and agree to be governed by the laws of India
                            including but not limited to the laws applicable to data protection
                            and privacy. If you do not agree please do not use or access our Platform.</p>
                        <h4 class='second_header'>Collection of Your Information</h4>
                        <p class='first_para'>When you use our Platform, we collect and store your information which is
                            provided by you from time to time. In general, you can browse the Platform
                            without telling us who you are or revealing any personal information about yourself. Once
                            you give us your personal information, you are not
                            anonymous to us. Where possible, we indicate which fields are required and which fields are
                            optional. You always have the option to not provide
                            information by choosing not to use a particular service, product or feature on the Platform.
                        </p>
                        <p class='first_para'>We may track your buying behaviour, preferences, and other information
                            that you choose to provide on our Platform. We use this information to do
                            internal research on our users' demographics, interests, and behaviour to better understand,
                            protect and serve our users. This information is compiled
                            and analysed on an aggregated basis. This information may include the URL that you just came
                            from (whether this URL is on our Platform or not),
                            which URL you next go to (whether this URL is on our Platform or not), your computer browser
                            information, and your IP address.</p>
                        <p class='first_para'>We may collect personal information (such as email address, delivery
                            address, name, phone number, credit card/debit card and other payment
                            instrument details) from you when you set up an account or transact with us or participate
                            in any event or contest. While you can browse some
                            sections of our Platform without being a registered member, certain activities (such as
                            placing an order or consuming our online content or services)
                            do require registration. We use your contact information to send you offers based on your
                            previous orders and your interests.</p>
                        <p class='first_para'>If you choose to post messages on our message boards, chat rooms or other
                            message areas or leave feedback on the Platform or the social media
                            handles maintained by us or if you use voice commands or virtual try and buy or similar
                            feature to shop on the Platform, we will collect that
                            information you provide to us. We retain this information as necessary to resolve disputes,
                            provide customer support, troubleshoot problems or for
                            internal research and analysis as permitted by law.</p>
                        <p class='first_para'>If you send us personal correspondence, such as emails or letters, or if
                            other users or third parties send us correspondence about your activities or
                            postings on the Platform, we may collect such information into a file specific to you.</p>
                        <p class='first_para'>If you enrol into our SuperCoins Loyalty Program or similar programs
                            offered by Lets dine, we will collect and store your personal information such as
                            name, contact number, email address, communication address, date of birth, gender, zip code,
                            lifestyle information, demographic and work details
                            which is provided by you to Lets dine or a third-party business partner that operates
                            online/offline establishments or platforms where you can earn
                            Supercoins for purchase of goods and services, and redeem Supercoins. We will also collect
                            your information related to your transactions on Lets dine
                            platform and such third-party business partner platforms. When such third-party business
                            partner collects your personal information directly from you,
                            you will be governed by their privacy policies. Lets dine shall not be responsible for the
                            third-party business partner's privacy practices or the content of
                            their privacy policies, and we request you to read their privacy policies prior to
                            disclosing any information.</p>
                        <p class='first_para'>Lets dine has onboarded certain third-party business partners on the Platform
                            who specialise in the categories like travel ticket reservations, booking
                            online movie tickets, paying online bills and more (Ultra-Partners). If you use the services
                            of Ultra-Partners, you will be redirected to Ultra-Partners
                            websites/applications and your entry to Ultra-Partners websites/applications will be based
                            on your Lets dine login credentials after seeking your
                            permissions to share the data further. Lets dine shall not be responsible for the
                            Ultra-Partner's privacy practices or the content of their privacy policies,
                            and we request you to read their privacy policies prior to disclosing any information.</p>
                        <h4 class='second_header'>Use of Demographic / Profile Data / Your Information</h4>
                        <p class="first_para">We use your personal information to provide the product and services you request.
                            To the extent we use your personal information to market to you, we will provide you the ability to opt-out
                            of such uses. We use your personal information to assist sellers and business partners in
                            handling and fulfilling orders; enhancing customer experience; resolve disputes; troubleshoot problems;
                            help promote a safe service; collect money; measure consumer interest in our products and services;
                            inform you about online and offline offers, products, services, and updates; customize and enhance
                            your experience; detect and protect us against error, fraud and other criminal activity; enforce our
                            terms and conditions; and as otherwise described to you at the time of collection of information.</p>
                        <p class="first_para">With your consent, we may have access to your SMS, instant messages, contacts in your
                            directory, location, camera, photo gallery and device information. We may also request you to
                            provide your PAN, GST Number, Government issued ID cards/number and Know-your-Customer (KYC) details to:
                            (i) check your eligibility for certain products and services including but not limited to credit and payment products;
                            (ii) issue GST invoice for the products and services purchased for your business requirements; (iii) enhance your
                            experience on the Platform and provide you access to the products and services being offered by us, sellers,
                            affiliates or lending partners. You understand that your access to these products/services may be affected
                            in the event consent is not provided to us.</p>
                        <p class="first_para">In our efforts to continually improve our product and service offerings, we and our affiliates
                            collect and analyse demographic and profile data about our users' activity on our Platform.
                            We identify and use your IP address to help diagnose problems with our server, and to administer
                            our Platform. Your IP address is also used to help identify you and to gather broad demographic
                            information</p>
                        <p class="first_para">We will occasionally ask you to participate in optional surveys conducted either by
                            us or through a third-party market research agency. These surveys may ask you for personal information,
                            contact information, date of birth, demographic information (like zip code, age, or income level),
                            attributes such as your interests, household or lifestyle information, your purchasing behaviour or history,
                            preferences, and other such information that you may choose to provide. The surveys may involve collection
                            of voice data or video recordings, the participation of which would purely be voluntary in nature. We use
                            this data to tailor your experience at our Platform, providing you with content that we think you might
                            be interested in and to display content according to your preferences.</p>
                        <h4 class="second_header">Cookies</h4>
                        <p class="first_para">We use data collection devices such as "cookies" on certain pages of
                            the Platform to help analyse our web page flow, measure promotional effectiveness,
                            and promote trust and safety. 'Cookies" are small files placed on your hard drive that assist
                            us in providing our services. Cookies do not contain any of your personal information. We offer
                            certain features that are only available through the use of a "cookie". We also use cookies to
                            allow you to enter your password less frequently during a session. Cookies can also help us provide
                            information that is targeted to your interests. Most cookies are usession cookies," meaning that
                            they are automatically deleted from your hard drive at the end of a session. You are always free
                            to decline/delete our cookies if your browser permits, although in that case you may not be able
                            to use certain features on the Platform and you may be required to re-enter your password more
                            frequently during a session. Additionally, you may encounter "cookies" or other similar devices on
                            certain pages of the Platform that are placed by third parties. We do not control the use of cookies
                            by third parties. We use cookies from third-party partners such as Google Analytics for marketing and
                            analytical purposes. Google Analytics help us understand how our customers use the site. You can read
                            more about how Google uses your personal information here is a option Lets dine's Privacy policy You can
                            opt-out of Google Analytics here. You can also control the use of cookies at the individual browser
                            level, but if you choose to disable cookies, it may limit your use of certain features or functions
                            on the services.</p>
                        <h4 class="second_header">Sharing of personal information</h4>
                        <p class="first_para">We may share personal information internally within Lets dine group companies,
                            affiliates, related companies and with other third parties for purposes of providing products
                            and services offered by them, such as, the deferred payment options Lets dine PayLater offered
                            by Lets dine Advanz Private Limited through its lending partners. These entities and affiliates
                            may share such information with their affiliates, business partners and other third parties
                            for the purpose of providing you their products and services and may market to you as a result
                            of such sharing unless you explicitly opt-out.</p>
                        <p class="first_para">We may disclose your personal information to third parties, such as sellers,
                            business partners. This disclosure may be required for us to provide you access to our products
                            and services; for fulfilment of your orders; for enhancing your experience; for providing feedback
                            on products; to collect payments from you; to comply with our legal obligations; to conduct market
                            research or surveys; to enforce our Terms of Use; to facilitate our marketing and advertising
                            activities; to analyse data; for customer service assistance; to prevent, detect, mitigate,
                            and investigate fraudulent or illegal activities related to our product and services.
                            We do not disclose your personal information to third parties for their marketing and
                            advertising purposes without your explicit consent.</p>
                        <p class="first_para">We may disclose personal information if required to do so by law or in the good
                            faith belief that such disclosure is reasonably necessary to respond to subpoenas, court orders,
                            or other legal process. We may disclose personal information to law enforcement agencies,
                            third party rights owners, or others in the good faith belief that such disclosure is
                            reasonably necessary to: enforce our Terms of Use or Privacy Policy; respond to claims that an
                            advertisement, posting or other content violatesthe rights of a third party; or protect the rights,
                            property or personal safety of our users or the general public.</p>
                        <p class="first_para">We and our affiliates will share / sell some or all of your personal information
                            with another business entity should we (or our assets) plan to merge with, or be acquired by
                            that business entity, or re-organization, amalgamation, restructuring of business. Should such
                            a transaction occur that other business entity (or the new combined entity) will be required
                            to follow this Privacy Policy with respect to your personal information.</p>
                        <h4 class="second_header">Security Precautions</h4>
                        <p class="first_para">We maintain reasonable physical, electronic and procedural safeguards to
                            protect your information. Whenever you access your account information, we offer the use of
                            a secure server. Once your information is in our possession, we adhere to our security
                            guidelines to protect it against unauthorized access. However, by using the Platform,
                            the users accept the inherent security implications of data transmission over the
                            internet and the World Wide Web which cannot always be guaranteed as completely secure,
                            and therefore, there would always remain certain inherent risks regarding use of the Platform.
                            Users are responsible for ensuring the protection of login and password records for their account.</p>
                        <h4 class="second_header">Advertisements on Platform</h4>
                        <p class="first_para">We use third-party advertising companies to serve ads when you visit
                            our Platform. These companies may use information (not including your name, address,
                             email address, or telephone number) about your visits to this and other websites
                             in order to provide advertisements about goods and services of interest to you.
                             You have an option to opt out from tracking of personalized advertising using the
                             "Opt out of Ads Personalization" settings using your device's settings application.
                             Lets dine will have no access to your GAID once you select this feature.</p>
                        <h4 class="second_header">Children Information</h4>
                        <p class="first_para">Use of our Platform is available only to persons who can form a
                            legally binding contract under the Indian Contract Act, 1872. We do not knowingly
                            solicit or collect personal information from children under the age of 18 years.
                            If you have shared any personal information of children under the age of 18 years,
                            you represent that you have the authority to do so and permit us to use the
                            information in accordance with this Privacy Policy.</p>
                        <h4 class="second_header">Customer Support</h4>
                        <p class="first_para">You can reach our customer support team to address any Of your queries
                            or complaints related to product and services by clicking the link, selecting your order
                            and choosing 'Need Help</p>
                        <h4 class="second_header">Queries related to Privacy Policy</h4>
                        <p class="first_para">If you have a query, concern, or complaint in relation to collection
                            or usage of your personal information under this Privacy Policy, please contact us
                            at privacy.grievance@letsdine.com.</p>

                    </div>

                </div>
            </div>
        </div>
    </section>
@endsection
