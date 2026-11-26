<?php

namespace Database\Seeders;

use App\Helpers\Generate;
use App\Models\GlobalParameter;
use Illuminate\Database\Seeder;

class GlobalParameterSeeder extends Seeder
{
    /**
    * Run the database seeds.
    *
    * @return void
    */
    public function run()
    {
        GlobalParameter::insert([
            [
                'uuid' => Generate::uuid(),
                'name' => "Support",
                'code' => "support_whatsapp_number",
                'description' => '',
                'value' => '08123456789',
                'type' => 'app_configuration_information',
                'editor_type' => 1
            ],
            [
                'uuid' => Generate::uuid(),
                'name' => "Term & Condition",
                'code' => "term_and_condition",
                'description' => '',
                'value' => '<h1>Lorem ipsum dolor sit amet consectetuer adipiscing
                elit</h1>
                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing
                elit. Aenean commodo ligula eget dolor. Aenean massa
                <strong>strong</strong>. Cum sociis natoque penatibus
                et magnis dis parturient montes, nascetur ridiculus
                mus. Donec quam felis, ultricies nec, pellentesque
                eu, pretium quis, sem. Nulla consequat massa quis
                enim. Donec pede justo, fringilla vel, aliquet nec,
                vulputate eget, arcu. In enim justo, rhoncus ut,
                imperdiet a, venenatis vitae, justo. Nullam dictum
                felis eu pede <a class="external ext" href="#">link</a>
                mollis pretium. Integer tincidunt. Cras dapibus.
                Vivamus elementum semper nisi. Aenean vulputate
                eleifend tellus. Aenean leo ligula, porttitor eu,
                consequat vitae, eleifend ac, enim. Aliquam lorem ante,
                dapibus in, viverra quis, feugiat a, tellus. Phasellus
                viverra nulla ut metus varius laoreet. Quisque rutrum.
                Aenean imperdiet. Etiam ultricies nisi vel augue.
                Curabitur ullamcorper ultricies nisi.</p>
                <h1>Lorem ipsum dolor sit amet consectetuer adipiscing
                elit</h1>
                <h2>Aenean commodo ligula eget dolor aenean massa</h2>
                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing
                elit. Aenean commodo ligula eget dolor. Aenean massa.
                Cum sociis natoque penatibus et magnis dis parturient
                montes, nascetur ridiculus mus. Donec quam felis,
                ultricies nec, pellentesque eu, pretium quis, sem.</p>
                <h2>Aenean commodo ligula eget dolor aenean massa</h2>
                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing
                elit. Aenean commodo ligula eget dolor. Aenean massa.
                Cum sociis natoque penatibus et magnis dis parturient
                montes, nascetur ridiculus mus. Donec quam felis,
                ultricies nec, pellentesque eu, pretium quis, sem.</p>
                <ul>
                  <li>Lorem ipsum dolor sit amet consectetuer.</li>
                  <li>Aenean commodo ligula eget dolor.</li>
                  <li>Aenean massa cum sociis natoque penatibus.</li>
                </ul>
                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing
                elit. Aenean commodo ligula eget dolor. Aenean massa.
                Cum sociis natoque penatibus et magnis dis parturient
                montes, nascetur ridiculus mus. Donec quam felis,
                ultricies nec, pellentesque eu, pretium quis, sem.</p>
                <form action="#" method="post">
                  <fieldset>
                    <label for="name">Name:</label>
                    <input type="text" id="name" placeholder="Enter your
                full name" />

                    <label for="email">Email:</label>
                    <input type="email" id="email" placeholder="Enter
                your email address" />

                    <label for="message">Message:</label>
                    <textarea id="message" placeholder="Whats on your
                mind?"></textarea>

                    <input type="submit" value="Send message" />

                  </fieldset>
                </form>
                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing
                elit. Aenean commodo ligula eget dolor. Aenean massa.
                Cum sociis natoque penatibus et magnis dis parturient
                montes, nascetur ridiculus mus. Donec quam felis,
                ultricies nec, pellentesque eu, pretium quis, sem.</p>
                <table class="data">
                  <tr>
                    <th>Entry Header 1</th>
                    <th>Entry Header 2</th>
                    <th>Entry Header 3</th>
                    <th>Entry Header 4</th>
                  </tr>
                  <tr>
                    <td>Entry First Line 1</td>
                    <td>Entry First Line 2</td>
                    <td>Entry First Line 3</td>
                    <td>Entry First Line 4</td>
                  </tr>
                  <tr>
                    <td>Entry Line 1</td>
                    <td>Entry Line 2</td>
                    <td>Entry Line 3</td>
                    <td>Entry Line 4</td>
                  </tr>
                  <tr>
                    <td>Entry Last Line 1</td>
                    <td>Entry Last Line 2</td>
                    <td>Entry Last Line 3</td>
                    <td>Entry Last Line 4</td>
                  </tr>
                </table>
                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing
                elit. Aenean commodo ligula eget dolor. Aenean massa.
                Cum sociis natoque penatibus et magnis dis parturient
                montes, nascetur ridiculus mus. Donec quam felis,
                ultricies nec, pellentesque eu, pretium quis, sem.</p>',
                'type' => 'app_configuration_information',
                'editor_type' => 2
            ],
            [
                'uuid' => Generate::uuid(),
                'name' => "Privacy Policy",
                'code' => "privacy_policy",
                'description' => '',
                'value' => '<h1>Lorem ipsum dolor sit amet consectetuer adipiscing
                elit</h1>
                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing
                elit. Aenean commodo ligula eget dolor. Aenean massa
                <strong>strong</strong>. Cum sociis natoque penatibus
                et magnis dis parturient montes, nascetur ridiculus
                mus. Donec quam felis, ultricies nec, pellentesque
                eu, pretium quis, sem. Nulla consequat massa quis
                enim. Donec pede justo, fringilla vel, aliquet nec,
                vulputate eget, arcu. In enim justo, rhoncus ut,
                imperdiet a, venenatis vitae, justo. Nullam dictum
                felis eu pede <a class="external ext" href="#">link</a>
                mollis pretium. Integer tincidunt. Cras dapibus.
                Vivamus elementum semper nisi. Aenean vulputate
                eleifend tellus. Aenean leo ligula, porttitor eu,
                consequat vitae, eleifend ac, enim. Aliquam lorem ante,
                dapibus in, viverra quis, feugiat a, tellus. Phasellus
                viverra nulla ut metus varius laoreet. Quisque rutrum.
                Aenean imperdiet. Etiam ultricies nisi vel augue.
                Curabitur ullamcorper ultricies nisi.</p>
                <h1>Lorem ipsum dolor sit amet consectetuer adipiscing
                elit</h1>
                <h2>Aenean commodo ligula eget dolor aenean massa</h2>
                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing
                elit. Aenean commodo ligula eget dolor. Aenean massa.
                Cum sociis natoque penatibus et magnis dis parturient
                montes, nascetur ridiculus mus. Donec quam felis,
                ultricies nec, pellentesque eu, pretium quis, sem.</p>
                <h2>Aenean commodo ligula eget dolor aenean massa</h2>
                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing
                elit. Aenean commodo ligula eget dolor. Aenean massa.
                Cum sociis natoque penatibus et magnis dis parturient
                montes, nascetur ridiculus mus. Donec quam felis,
                ultricies nec, pellentesque eu, pretium quis, sem.</p>
                <ul>
                  <li>Lorem ipsum dolor sit amet consectetuer.</li>
                  <li>Aenean commodo ligula eget dolor.</li>
                  <li>Aenean massa cum sociis natoque penatibus.</li>
                </ul>
                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing
                elit. Aenean commodo ligula eget dolor. Aenean massa.
                Cum sociis natoque penatibus et magnis dis parturient
                montes, nascetur ridiculus mus. Donec quam felis,
                ultricies nec, pellentesque eu, pretium quis, sem.</p>
                <form action="#" method="post">
                  <fieldset>
                    <label for="name">Name:</label>
                    <input type="text" id="name" placeholder="Enter your
                full name" />

                    <label for="email">Email:</label>
                    <input type="email" id="email" placeholder="Enter
                your email address" />

                    <label for="message">Message:</label>
                    <textarea id="message" placeholder="Whats on your
                mind?"></textarea>

                    <input type="submit" value="Send message" />

                  </fieldset>
                </form>
                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing
                elit. Aenean commodo ligula eget dolor. Aenean massa.
                Cum sociis natoque penatibus et magnis dis parturient
                montes, nascetur ridiculus mus. Donec quam felis,
                ultricies nec, pellentesque eu, pretium quis, sem.</p>
                <table class="data">
                  <tr>
                    <th>Entry Header 1</th>
                    <th>Entry Header 2</th>
                    <th>Entry Header 3</th>
                    <th>Entry Header 4</th>
                  </tr>
                  <tr>
                    <td>Entry First Line 1</td>
                    <td>Entry First Line 2</td>
                    <td>Entry First Line 3</td>
                    <td>Entry First Line 4</td>
                  </tr>
                  <tr>
                    <td>Entry Line 1</td>
                    <td>Entry Line 2</td>
                    <td>Entry Line 3</td>
                    <td>Entry Line 4</td>
                  </tr>
                  <tr>
                    <td>Entry Last Line 1</td>
                    <td>Entry Last Line 2</td>
                    <td>Entry Last Line 3</td>
                    <td>Entry Last Line 4</td>
                  </tr>
                </table>
                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing
                elit. Aenean commodo ligula eget dolor. Aenean massa.
                Cum sociis natoque penatibus et magnis dis parturient
                montes, nascetur ridiculus mus. Donec quam felis,
                ultricies nec, pellentesque eu, pretium quis, sem.</p>',
                'type' => 'app_configuration_information',
                'editor_type' => 2
            ],
        ]);
    }
}
