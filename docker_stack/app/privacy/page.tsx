import type { Metadata } from 'next'
import Link from 'next/link'

export const metadata: Metadata = {
  title: 'Privacy Policy - Panic Study',
  description: 'Privacy policy for Panic Study - how we collect, store, use, and share your information.',
}

export default function PrivacyPage() {
  return (
    <>
      {/* Hero Section */}
      <section 
        className="section-hero inner-page bg-image"
        style={{
          backgroundImage: `url('/images/hero_1_dark.jpg')`,
          borderBottomRightRadius: '120px 120px',
          borderBottomLeftRadius: '120px 120px'
        }}
        id="home-section"
      >
        <div className="container">
          <div className="row">
            <div className="col-md-7">
              <h1 className="text-white font-weight-bold">Privacy</h1>
              <div className="custom-breadcrumbs">
                <Link href="/">Home</Link> /
                <span className="text-white"><strong>Privacy</strong></span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section className="site-section pb-0">
        <div className="container">
          <div className="row align-items-center">
            <div className="col-lg-6 mb-5 mb-lg-0">
            </div>

            <div data-custom-class="body">
              <div>
                <strong><span style={{ fontSize: '26px' }}>
                  <span data-custom-class="title">PRIVACY NOTICE</span>
                </span></strong>
              </div>
              <div><br /></div>
              <div>
                <span style={{ color: 'rgb(127, 127, 127)' }}>
                  <strong><span style={{ fontSize: '15px' }}>
                    <span data-custom-class="subtitle">Last updated September 10, 2022</span>
                  </span></strong>
                </span>
              </div>
              <div><br /></div>
              <div><br /></div>
              <div><br /></div>
              <div style={{ lineHeight: 1.5 }}>
                <span style={{ color: 'rgb(127, 127, 127)' }}>
                  <span style={{ color: 'rgb(89, 89, 89)', fontSize: '15px' }}>
                    <span data-custom-class="body_text">
                      This privacy notice for Panic Study (&quot;<strong>Company</strong>&quot;, &quot;<strong>we</strong>&quot;, &quot;<strong>us</strong>&quot;, or &quot;<strong>our</strong>&quot;), describes how and why we might collect, store, use, and/or share (&quot;<strong>process</strong>&quot;) your information when you use our services (&quot;<strong>Services</strong>&quot;), such as when you:
                    </span>
                  </span>
                </span>
              </div>
              <ul>
                <li style={{ lineHeight: 1.5 }}>
                  <span style={{ fontSize: '15px', color: 'rgb(89, 89, 89)' }}>
                    <span data-custom-class="body_text">
                      Visit our website at <a href="https://panicstudy.com" target="_blank" data-custom-class="link">https://panicstudy.com</a>, or any website of ours that links to this privacy notice
                    </span>
                  </span>
                </li>
              </ul>
              <ul>
                <li style={{ lineHeight: 1.5 }}>
                  <span style={{ fontSize: '15px', color: 'rgb(89, 89, 89)' }}>
                    <span data-custom-class="body_text">
                      Engage with us in other related ways, including any sales, marketing, or events
                    </span>
                  </span>
                </li>
              </ul>
              <div style={{ lineHeight: 1.5 }}>
                <span style={{ fontSize: '15px' }}>
                  <span style={{ color: 'rgb(127, 127, 127)' }}>
                    <span data-custom-class="body_text">
                      <strong>Questions or concerns? </strong>Reading this privacy notice will help you understand your privacy rights and choices. If you do not agree with our policies and practices, please do not use our Services. If you still have any questions or concerns, please contact us at jietao@panicstudy.com.
                    </span>
                  </span>
                </span>
              </div>
              <div style={{ lineHeight: 1.5 }}><br /></div>
              <div style={{ lineHeight: 1.5 }}><br /></div>
              <div style={{ lineHeight: 1.5 }}>
                <strong><span style={{ fontSize: '15px' }}>
                  <span data-custom-class="heading_1">SUMMARY OF KEY POINTS</span>
                </span></strong>
              </div>
              <div style={{ lineHeight: 1.5 }}><br /></div>
              <div style={{ lineHeight: 1.5 }}>
                <span style={{ fontSize: '15px' }}>
                  <span data-custom-class="body_text">
                    <strong><em>This summary provides key points from our privacy notice, but you can find out more details about any of these topics by clicking the link following each key point or by using our table of contents below to find the section you are looking for.</em></strong>
                  </span>
                </span>
              </div>
              <div style={{ lineHeight: 1.5 }}><br /></div>
              <div style={{ lineHeight: 1.5 }}>
                <span style={{ fontSize: '15px' }}>
                  <span data-custom-class="body_text">
                    <strong>What personal information do we process?</strong> When you visit, use, or navigate our Services, we may process personal information depending on how you interact with Panic Study and the Services, the choices you make, and the products and features you use.
                  </span>
                </span>
              </div>
              <div style={{ lineHeight: 1.5 }}><br /></div>
              <div style={{ lineHeight: 1.5 }}>
                <span style={{ fontSize: '15px' }}>
                  <span data-custom-class="body_text">
                    <strong>Do we process any sensitive personal information?</strong> We may process sensitive personal information when necessary with your consent or as otherwise permitted by applicable law.
                  </span>
                </span>
              </div>
              <div style={{ lineHeight: 1.5 }}><br /></div>
              <div style={{ lineHeight: 1.5 }}>
                <span style={{ fontSize: '15px' }}>
                  <span data-custom-class="body_text">
                    <strong>Do we receive any information from third parties?</strong> We do not receive any information from third parties.
                  </span>
                </span>
              </div>
              <div style={{ lineHeight: 1.5 }}><br /></div>
              <div style={{ lineHeight: 1.5 }}>
                <span style={{ fontSize: '15px' }}>
                  <span data-custom-class="body_text">
                    <strong>How do we process your information?</strong> We process your information to provide, improve, and administer our Services, communicate with you, for security and fraud prevention, and to comply with law. We may also process your information for other purposes with your consent. We process your information only when we have a valid legal reason to do so.
                  </span>
                </span>
              </div>
              <div style={{ lineHeight: 1.5 }}><br /></div>
              <div style={{ lineHeight: 1.5 }}>
                <span style={{ fontSize: '15px' }}>
                  <span data-custom-class="body_text">
                    <strong>In what situations and with which parties do we share personal information?</strong> We may share information in specific situations and with specific third parties.
                  </span>
                </span>
              </div>
              <div style={{ lineHeight: 1.5 }}><br /></div>
              <div style={{ lineHeight: 1.5 }}>
                <span style={{ fontSize: '15px' }}>
                  <span data-custom-class="body_text">
                    <strong>How do we keep your information safe?</strong> We have organizational and technical processes and procedures in place to protect your personal information. However, no electronic transmission over the internet or information storage technology can be guaranteed to be 100% secure, so we cannot promise or guarantee that hackers, cybercriminals, or other unauthorized third parties will not be able to defeat our security and improperly collect, access, steal, or modify your information.
                  </span>
                </span>
              </div>
              <div style={{ lineHeight: 1.5 }}><br /></div>
              <div style={{ lineHeight: 1.5 }}>
                <span style={{ fontSize: '15px' }}>
                  <span data-custom-class="body_text">
                    <strong>What are your rights?</strong> Depending on where you are located geographically, the applicable privacy law may mean you have certain rights regarding your personal information.
                  </span>
                </span>
              </div>
              <div style={{ lineHeight: 1.5 }}><br /></div>
              <div style={{ lineHeight: 1.5 }}>
                <span style={{ fontSize: '15px' }}>
                  <span data-custom-class="body_text">
                    <strong>How do you exercise your rights?</strong> The easiest way to exercise your rights is by contacting us via email here: jietao@panicstudy.com
                    <br />
                    <br />
                    We will consider and act upon any request in accordance with applicable data protection laws.
                  </span>
                </span>
              </div>
              <div style={{ lineHeight: 1.5 }}><br /></div>
              <div style={{ lineHeight: 1.5 }}>
                <span style={{ fontSize: '15px' }}>
                  <span data-custom-class="body_text">
                    Want to learn more about what Panic Study does with any information we collect? Review the privacy notice in full.
                  </span>
                </span>
              </div>
            </div>
          </div>
        </div>
      </section>
    </>
  )
}