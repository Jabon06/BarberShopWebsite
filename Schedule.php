<!-- The outer wrapper is a div so headings can sit between the lists.
     Only <li> elements are allowed directly inside a <ul>. -->
<div class="schedule">
  <h2>Pick a time slot</h2>
  <ul id="Timeslots">
    <li id="9am" class="timeslot">
      <label><input type="checkbox" class="checkbox"/> 9am - 10am</label>
    </li>
    <li id="10am" class="timeslot">
      <label><input type="checkbox" class="checkbox"/> 10am - 11am</label>
    </li>
    <li id="11am" class="timeslot">
      <label><input type="checkbox" class="checkbox"/> 11am - 12pm</label>
    </li>
    <li id="12pm" class="timeslot">
      <label><input type="checkbox" class="checkbox"/> 12pm - 1pm</label>
    </li>
    <li id="1pm" class="timeslot">
      <label><input type="checkbox" class="checkbox"/> 1pm - 2pm</label>
    </li>
    <li id="2pm" class="timeslot">
      <label><input type="checkbox" class="checkbox"/> 2pm - 3pm</label>
    </li>
    <li id="3pm" class="timeslot">
      <label><input type="checkbox" class="checkbox"/> 3pm - 4pm</label>
    </li>
    <li id="4pm" class="timeslot">
      <label><input type="checkbox" class="checkbox"/> 4pm - 5pm</label>
    </li>
    <li id="5pm" class="timeslot">
      <label><input type="checkbox" class="checkbox"/> 5pm - 6pm</label>
    </li>
    <li id="6pm" class="timeslot">
      <label><input type="checkbox" class="checkbox"/> 6pm - 7pm</label>
    </li>
    <li id="7pm" class="timeslot">
      <label><input type="checkbox" class="checkbox"/> 7pm - 8pm</label>
    </li>
    <li id="8pm" class="timeslot">
      <label><input type="checkbox" class="checkbox"/> 8pm - 9pm</label>
    </li>
  </ul>
  <script>onetimeslot()</script>

  <h2>Choose a haircut</h2>
  <ul class="service-list">
    <li id="undercut" data-name="Undercut" data-time="40" data-cost="40">
      <label><input type="checkbox" class="checkbox" onchange="updatetotals(event)" /> Undercut - $40 (40 min)</label>
    </li>
    <li id="classic-quiff" data-name="Classic Quiff" data-time="45" data-cost="45">
      <label><input type="checkbox" class="checkbox" onchange="updatetotals(event)" /> Classic Quiff - $45 (45 min)</label>
    </li>
    <li id="classic-pompadour" data-name="Classic Pompadour" data-time="50" data-cost="50">
      <label><input type="checkbox" class="checkbox" onchange="updatetotals(event)" /> Classic Pompadour - $50 (50 min)</label>
    </li>
    <li id="the-crew-cut" data-name="The Crew Cut" data-time="30" data-cost="35">
      <label><input type="checkbox" class="checkbox" onchange="updatetotals(event)" /> The Crew Cut - $35 (30 min)</label>
    </li>
    <li id="the-buzz-cut-military-cut" data-name="The Buzz Cut (Military Cut)" data-time="20" data-cost="30">
      <label><input type="checkbox" class="checkbox" onchange="updatetotals(event)" /> The Buzz Cut (Military Cut) - $30 (20 min)</label>
    </li>
    <li id="the-side-part" data-name="The Side Part" data-time="40" data-cost="40">
      <label><input type="checkbox" class="checkbox" onchange="updatetotals(event)" /> The Side Part - $40 (40 min)</label>
    </li>
    <li id="tousled-the-bad-boy-cut" data-name="Tousled – The Bad Boy Cut" data-time="45" data-cost="45">
      <label><input type="checkbox" class="checkbox" onchange="updatetotals(event)" /> Tousled – The Bad Boy Cut - $45 (45 min)</label>
    </li>
    <li id="long-round-layered" data-name="Long Round Layered" data-time="60" data-cost="50">
      <label><input type="checkbox" class="checkbox" onchange="updatetotals(event)" /> Long Round Layered - $50 (60 min)</label>
    </li>
    <li id="drop-fade" data-name="Drop Fade" data-time="45" data-cost="45">
      <label><input type="checkbox" class="checkbox" onchange="updatetotals(event)" /> Drop Fade - $45 (45 min)</label>
    </li>
    <li id="bald-head" data-name="Bald Head" data-time="30" data-cost="30">
      <label><input type="checkbox" class="checkbox" onchange="updatetotals(event)" /> Bald Head - $30 (30 min)</label>
    </li>
    <li id="kids-haircut" data-name="Kids Haircut" data-time="25" data-cost="20">
      <label><input type="checkbox" class="checkbox" onchange="updatetotals(event)" /> Kids Haircut - $20 (25 min)</label>
    </li>
    <li id="low-fade" data-name="Low Fade" data-time="35" data-cost="30">
      <label><input type="checkbox" class="checkbox" onchange="updatetotals(event)" /> Low Fade - $30 (35 min)</label>
    </li>
    <li id="high-fade" data-name="High Fade" data-time="35" data-cost="30">
      <label><input type="checkbox" class="checkbox" onchange="updatetotals(event)" /> High Fade - $30 (35 min)</label>
    </li>
    <li id="taper-fade" data-name="Taper Fade" data-time="25" data-cost="25">
      <label><input type="checkbox" class="checkbox" onchange="updatetotals(event)" /> Taper Fade - $25 (25 min)</label>
    </li>
  </ul>

  <h2>Optional Services</h2>
  <ul class="service-list">
    <li id="beard-trim" data-name="Beard Trim" data-time="5" data-cost="15">
      <label><input type="checkbox" class="checkbox" onchange="updatetotals(event)" /> Beard Trim - $15 (5 min)</label>
    </li>
    <li id="beard-shaping" data-name="Beard Shaping" data-time="10" data-cost="30">
      <label><input type="checkbox" class="checkbox" onchange="updatetotals(event)" /> Beard Shaping - $30 (10 min)</label>
    </li>
    <li id="hot-towel-shave" data-name="Hot Towel Shave" data-time="10" data-cost="30">
      <label><input type="checkbox" class="checkbox" onchange="updatetotals(event)" /> Hot Towel Shave - $30 (10 min)</label>
    </li>
    <li id="hair-wash" data-name="Hair Wash" data-time="10" data-cost="8">
      <label><input type="checkbox" class="checkbox" onchange="updatetotals(event)" /> Hair Wash - $8 (10 min)</label>
    </li>
    <li id="hair-styling" data-name="Hair Styling" data-time="" data-cost="10">
      <label><input type="checkbox" class="checkbox" onchange="updatetotals(event)" /> Hair Styling - $10</label>
    </li>
    <li id="eyebrow-trim" data-name="Eyebrow Trim" data-time="5" data-cost="15">
      <label><input type="checkbox" class="checkbox" onchange="updatetotals(event)" /> Eyebrow Trim - $15 (5 min)</label>
    </li>
    <li id="line-up-shape-up" data-name="Line Up / Shape Up" data-time="15" data-cost="15">
      <label><input type="checkbox" class="checkbox" onchange="updatetotals(event)" /> Line Up / Shape Up - $15 (15 min)</label>
    </li>
    <li id="color-treatments" data-name="Color Treatments" data-time="" data-cost="">
      <label><input type="checkbox" class="checkbox" onchange="updatetotals(event)" /> Color Treatments (price varies)</label>
    </li>
  </ul>
</div>
