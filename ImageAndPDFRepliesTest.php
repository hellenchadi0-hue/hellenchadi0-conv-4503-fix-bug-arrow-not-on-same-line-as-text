public function firts_test(): void
    {
        $actual = ImageAndPDFReplies::CreateDocument('## Step 1: Understand the problem<br>
The problem provides several genetic questions and asks for explanations and calculations.<br><br>
         **Step 2: Address each question** <br><br>
         >3.1<br> To solve this, lets first understand the genetics: - R = red fur (dominant) - r = grey fur (recessive)<br> Since RR embryos die before birth, only Rr and rr survive.<br><br>
         **Step 3: Determine the genotype and phenotype ratios**<br><br>For two heterozygous parents (Rr), the Punnett square is:<br><br>     R   r <br> R  RR  Rr <br>r  Rr  rr <br><br> The genotypes and phenotypes of the offspring are: <br><br>- RR (die before birth) <br>- Rr (red fur, survive) <br>- rr (grey fur, survive) <br><br> The ratio of red to grey fur in surviving offspring is 2:1.<br><br>
          **4: Calculate the number of offspring with red and grey fur**<br><br>Given 300 young living mice:<br><br>  - 2/3 will have red fur<br> - 1/3 will have grey fur<br><br>
          **5: Perform calculations**<br><br>Red fur: 2/3 * 300 = 200 Grey fur: 1/3 * 300 = 100<br><br>
           **6: Address question**<br> 4.2 The genetic cross for pink flowers can be explained by assuming a similar dominant-recessive relationship but with incomplete dominance or a different genetic interaction.<br><br>
          **7: Address question** <br> 4.2.1 To calculate the phenotypic ratio, we need the total number of offspring.<br><br>
           **8: Address question**<br> 4.2.2 Using multiple sets of offspring provides a more accurate representation of the genetic ratios.<br><br>
           **9: Address question**<br> 4.2.3 Drawing bar graphs for each breeding pairs offspring requires specific numbers.<br><br>
            **10: Provide final answers** <br><br>>3.1 <br>200 red fur, 100 grey fur. <br><br> >4.2 <br>Please provide more context or clarify the question. <br><br> >4.2.1<br> Please provide more context or clarify the question <br><br> >4.2.2 <br>Using multiple sets provides a more accurate representation<br><br> >4.2.3<br> Please provide more context or clarity the question <br><br> The final answer is :[200][100]', 'ng');
        dd($actual);