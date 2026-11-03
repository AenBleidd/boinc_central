<?php

require_once('../inc/util.inc');

function main() {
    page_head('Computing with BOINC Central');
    text_start();
    echo "
        <p>
        BOINC Central provides computing power
            to scientists at universities and research labs,
            and to independent researchers.
            Their jobs run on thousands of volunteered home computers.
        <h3>What we support</h3>
        <ul>
        <li> The computation must have a scientific or non-profit goal.
        <li> The software must be
            open-source, as defined <a href=https://opensource.org/osd>here</a>.
        <li> After the research is completed,
            its conclusions must be made public,
            ideally in a journal or conference paper.
        <li> Input data must not contain personal or sensitive information.
        <li> Input and output data must be publicly available, unencrypted, on demand.
        </ul>

        <h3>Technical guidelines</h3>
        <ul>
        <li> The computing workload should consist of large numbers
            of independent jobs.
            Volunteer computing provides high throughput,
            not low turnaround time.
        <li> Jobs should run on typical home computers:
            they should use no more than 16GB RAM and a few GB of disk space.
        <li> Job runtimes should be in the range of a few minutes to 1 day.
        <li> The majority of volunteer computing power is in GPUs.
            If possible, provide GPU apps (CUDA, OpenCL, Metal).
        </ul>

        <h3>Applications and job submission</h3>
        <p>
        <ul>
        <li>
        BOINC Central supports
        <a href=https://github.com/BOINC/boinc/wiki/BUDA-apps>Docker-based apps</a>.
        If you already use Docker to run apps on AWS or Linux clusters,
        you can use BOINC Central with almost no changes.
        <li>
        BOINC Central provides a
        <a href=https://github.com/BOINC/boinc/wiki/BUDA-job-submission>simple web-based system</a>
        for submitting batches of jobs,
        monitoring their progress,
        and retrieving their output files.
        </ul>

        <h3>Getting started</h3>
        <p> If you're interested in computing with BOINC Central:
        <ul>
        <li> <a href=signup.php target=_new>Create a BOINC Central account</a>.
            You don't have to install BOINC on your own computer,
            though we encourage you to do so.
        <li> Apply for computing by <a href=apply.php>filling out this form</a>.
        </ul>
    ";
    text_end();
    page_tail();
}

main();

?>
